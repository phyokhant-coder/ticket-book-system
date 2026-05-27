<?php

namespace App\Http\Controllers;

use App\Mail\TicketPurchased;
use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $paymentMethods = array_keys(Ticket::paymentMethodOptions());

        $data = $request->validate([
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'integer|distinct|exists:seats,id',
            'purchaser_name' => 'required|string|max:255',
            'purchaser_email' => 'required|email|max:255',
            'payment_method' => ['required', 'string', Rule::in($paymentMethods)],
            'payment_screenshot' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $screenshotPath = $request->file('payment_screenshot')->store('payment-screenshots', 'public');

        try {
            $tickets = DB::transaction(function () use ($event, $data, $screenshotPath) {
                $seats = $event->seats()
                    ->whereIn('id', $data['seat_ids'])
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                if ($seats->count() !== count($data['seat_ids'])) {
                    throw ValidationException::withMessages([
                        'seat_ids' => 'One or more selected seats do not belong to this event.',
                    ]);
                }

                $orderedSeats = collect($data['seat_ids'])->map(fn ($seatId) => $seats[$seatId]);
                $unavailableSeat = $orderedSeats->first(fn ($seat) => ! $seat->is_available);

                if ($unavailableSeat) {
                    throw ValidationException::withMessages([
                        'seat_ids' => "Seat {$unavailableSeat->label} is no longer available.",
                    ]);
                }

                $paymentReference = strtoupper('PAY-'.Str::random(10));

                return $orderedSeats->map(function ($seat) use ($event, $data, $paymentReference, $screenshotPath) {
                    $ticket = Ticket::create([
                        'event_id' => $event->id,
                        'seat_id' => $seat->id,
                        'uuid' => Str::uuid()->toString(),
                        'ticket_code' => strtoupper('TKT-'.Str::random(8)),
                        'purchaser_name' => $data['purchaser_name'],
                        'purchaser_email' => $data['purchaser_email'],
                        'amount_cents' => $seat->price_cents,
                        'payment_method' => $data['payment_method'],
                        'payment_reference' => $paymentReference,
                        'payment_screenshot_path' => $screenshotPath,
                        'status' => Ticket::STATUS_PENDING_REVIEW,
                        'submitted_at' => now(),
                    ]);

                    $seat->update(['status' => 'reserved']);

                    return $ticket;
                });
            });
        } catch (ValidationException $exception) {
            Storage::disk('public')->delete($screenshotPath);

            throw $exception;
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($screenshotPath);

            Log::error('Ticket reservation failed during payment submission.', [
                'event_id' => $event->id,
                'seat_ids' => $data['seat_ids'] ?? [],
                'payment_method' => $data['payment_method'] ?? null,
                'error' => $exception->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'seat_ids' => config('app.debug')
                    ? 'Reservation failed: '.$exception->getMessage()
                    : 'We could not reserve your selected seats. Please review availability and try again.',
            ]);
        }

        $primaryTicket = $tickets->first();
        $message = 'Payment proof uploaded successfully. Your order is now waiting for admin confirmation.';

        return redirect()->route('tickets.confirmation', $primaryTicket->uuid)->with('success', $message);
    }

    public function confirmation(Ticket $ticket)
    {
        $ticket->load('event', 'seat');

        $tickets = Ticket::with('seat')
            ->where('payment_reference', $ticket->payment_reference)
            ->orderBy('seat_id')
            ->get();

        $orderTotalCents = $tickets->sum('amount_cents');

        return view('tickets.confirmation', compact('ticket', 'tickets', 'orderTotalCents'));
    }

    public function qr(Ticket $ticket)
    {
        abort_unless($ticket->isConfirmed(), 403);

        $payload = urlencode($ticket->ticket_code.'|'.$ticket->uuid);

        return redirect()->away("https://chart.googleapis.com/chart?chs=320x320&cht=qr&chl={$payload}&choe=UTF-8");
    }

    public function paymentQr(string $method)
    {
        $paymentMethod = Ticket::paymentMethodOptions()[$method] ?? null;

        abort_unless($paymentMethod, 404);

        $payload = urlencode(
            "Merchant: {$paymentMethod['account_name']}|Method: {$paymentMethod['label']}|Account: {$paymentMethod['account_number']}"
        );

        return redirect()->away("https://chart.googleapis.com/chart?chs=360x360&cht=qr&chl={$payload}&choe=UTF-8");
    }

    public function paymentProof(Request $request, Ticket $ticket)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        abort_unless($ticket->payment_screenshot_path, 404);

        return response()->file(Storage::disk('public')->path($ticket->payment_screenshot_path));
    }

    public function confirmPayment(Request $request, Ticket $ticket)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $confirmedTickets = DB::transaction(function () use ($ticket) {
            $tickets = Ticket::with(['event', 'seat'])
                ->where('payment_reference', $ticket->payment_reference)
                ->lockForUpdate()
                ->get();

            if ($tickets->isEmpty()) {
                throw ValidationException::withMessages([
                    'ticket' => 'This order could not be found.',
                ]);
            }

            if ($tickets->contains(fn ($item) => $item->status === Ticket::STATUS_REJECTED)) {
                throw ValidationException::withMessages([
                    'ticket' => 'Rejected orders cannot be confirmed.',
                ]);
            }

            foreach ($tickets as $orderTicket) {
                $orderTicket->seat()->update(['status' => 'booked']);
                $orderTicket->update([
                    'status' => Ticket::STATUS_CONFIRMED,
                    'confirmed_at' => now(),
                    'issued_at' => now(),
                ]);
            }

            return Ticket::with(['event', 'seat'])
                ->whereIn('id', $tickets->pluck('id'))
                ->get();
        });

        foreach ($confirmedTickets as $confirmedTicket) {
            Mail::to($confirmedTicket->purchaser_email)->send(new TicketPurchased($confirmedTicket));
        }

        return back()->with('success', 'Payment confirmed and tickets issued successfully.');
    }

    public function rejectPayment(Request $request, Ticket $ticket)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        DB::transaction(function () use ($ticket) {
            $tickets = Ticket::with('seat')
                ->where('payment_reference', $ticket->payment_reference)
                ->lockForUpdate()
                ->get();

            if ($tickets->isEmpty()) {
                throw ValidationException::withMessages([
                    'ticket' => 'This order could not be found.',
                ]);
            }

            if ($tickets->contains(fn ($item) => $item->status === Ticket::STATUS_CONFIRMED)) {
                throw ValidationException::withMessages([
                    'ticket' => 'Confirmed orders cannot be rejected.',
                ]);
            }

            foreach ($tickets as $orderTicket) {
                $orderTicket->seat()->update(['status' => 'available']);
                $orderTicket->update([
                    'status' => Ticket::STATUS_REJECTED,
                    'confirmed_at' => null,
                    'issued_at' => null,
                ]);
            }
        });

        return back()->with('success', 'Payment rejected and reserved seats released.');
    }
}
