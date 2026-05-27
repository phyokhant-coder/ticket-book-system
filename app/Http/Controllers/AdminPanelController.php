<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Event;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPanelController extends Controller
{
    public function loginPage()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $admin = Admin::where('email', $data['email'])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            return back()->withErrors(['email' => 'Invalid admin credentials'])->withInput();
        }

        session(['admin_id' => $admin->id, 'admin_name' => $admin->name]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_id', 'admin_name']);
        return redirect()->route('admin.login');
    }

    public function dashboard(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $eventsCount = Event::count();
        $confirmedTicketsCount = Ticket::where('status', Ticket::STATUS_CONFIRMED)->count();
        $pendingPaymentsCount = Ticket::where('status', Ticket::STATUS_PENDING_REVIEW)
            ->select('payment_reference')
            ->distinct()
            ->count('payment_reference');
        $availableSeats = Seat::where('status', 'available')->count();
        $reservedSeats = Seat::where('status', 'reserved')->count();

        return view('admin.dashboard', compact('eventsCount', 'confirmedTicketsCount', 'pendingPaymentsCount', 'availableSeats', 'reservedSeats'));
    }

    public function events(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $events = Event::withCount(['seats', 'tickets'])->orderBy('starts_at')->get();

        return view('admin.events', compact('events'));
    }

    public function tickets(Request $request)
    {
        if (! $request->session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $tickets = Ticket::with(['event', 'seat'])
            ->orderByRaw('COALESCE(submitted_at, created_at) desc')
            ->get();

        $orders = $tickets
            ->groupBy('payment_reference')
            ->map(function ($orderTickets) {
                $primaryTicket = $orderTickets->first();

                return [
                    'primary_ticket' => $primaryTicket,
                    'tickets' => $orderTickets->sortBy('seat.label')->values(),
                    'seat_labels' => $orderTickets->pluck('seat.label')->filter()->implode(', '),
                    'total_amount_cents' => $orderTickets->sum('amount_cents'),
                ];
            })
            ->values();

        return view('admin.tickets', compact('orders'));
    }
}
