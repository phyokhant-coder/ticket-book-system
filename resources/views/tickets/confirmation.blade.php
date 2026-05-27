@extends('layouts.app')

@section('content')
    <div class="card">
        <h2 style="margin-top:0;">
            @if ($ticket->status === \App\Models\Ticket::STATUS_CONFIRMED)
                Your digital tickets are ready
            @elseif ($ticket->status === \App\Models\Ticket::STATUS_REJECTED)
                Payment review was rejected
            @else
                Payment submitted for admin review
            @endif
        </h2>

        <p style="margin:.75rem 0 1.5rem; color:#475569;">
            @if ($ticket->status === \App\Models\Ticket::STATUS_CONFIRMED)
                Your payment has been confirmed. QR passes are now active for entry.
            @elseif ($ticket->status === \App\Models\Ticket::STATUS_REJECTED)
                The admin rejected this payment proof. Please contact support or submit a new booking.
            @else
                We received your payment screenshot. An admin will verify it before your tickets and QR passes become active.
            @endif
        </p>

        <div style="display:grid; gap:1.5rem;">
            <div style="display:grid; gap:1rem; padding:1.5rem; border-radius:1rem; background:#f8fafc; border:1px solid #e2e8f0;">
                <div><strong>Event</strong><div>{{ $ticket->event->name }}</div></div>
                <div><strong>Name</strong><div>{{ $ticket->purchaser_name }}</div></div>
                <div><strong>Email</strong><div>{{ $ticket->purchaser_email }}</div></div>
                <div><strong>Payment method</strong><div>{{ $ticket->payment_method_label }}</div></div>
                <div><strong>Seats</strong><div>{{ $tickets->pluck('seat.label')->join(', ') }}</div></div>
                <div><strong>Tickets</strong><div>{{ $tickets->count() }}</div></div>
                <div><strong>Total amount</strong><div>{{ '$'.number_format($orderTotalCents / 100, 2) }}</div></div>
                <div><strong>Payment reference</strong><div>{{ $ticket->payment_reference }}</div></div>
                <div><strong>Status</strong><div>{{ $ticket->status_label }}</div></div>
                <div><strong>Submitted</strong><div>{{ $ticket->submitted_at?->format('M d, Y h:i A') ?? 'N/A' }}</div></div>
                @if ($ticket->confirmed_at)
                    <div><strong>Confirmed</strong><div>{{ $ticket->confirmed_at->format('M d, Y h:i A') }}</div></div>
                @endif
            </div>

            <div class="card" style="padding:0;">
                <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
                    <h3 style="margin:0;">Order tickets</h3>
                </div>

                <div style="display:grid; gap:1rem; padding:1.5rem;">
                    @foreach ($tickets as $orderTicket)
                        <div style="display:grid; gap:1rem; padding:1rem; border:1px solid #e2e8f0; border-radius:1rem; background:#fff;">
                            <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:1rem;">
                                <div>
                                    <strong>{{ $orderTicket->seat->label }}</strong>
                                    <div style="color:#475569;">Row {{ $orderTicket->seat->row }}, Seat {{ $orderTicket->seat->number }}</div>
                                </div>
                                <div style="text-align:right;">
                                    <div>{{ $orderTicket->amount_formatted }}</div>
                                    <div style="color:#475569;">{{ $orderTicket->ticket_code }}</div>
                                </div>
                            </div>

                            @if ($orderTicket->isConfirmed())
                                <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                                    <a class="button button-primary" href="{{ route('tickets.qr', $orderTicket) }}" target="_blank">Open QR pass</a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($ticket->status !== \App\Models\Ticket::STATUS_CONFIRMED)
                <div style="padding:1rem; border-radius:1rem; background:#fff7ed; border:1px solid #fed7aa; color:#9a3412;">
                    Your seats are temporarily reserved while this payment is under review.
                </div>
            @endif
        </div>
    </div>
@endsection
