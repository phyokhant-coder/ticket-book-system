@extends('layouts.app')

@section('content')
    <div style="display:grid; gap:1.5rem;">
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;">Payment reviews</h2>
                <p class="text-muted" style="margin:.5rem 0 0;">Review each order, inspect the payment screenshot, and confirm or reject the tickets.</p>
            </div>
            <a class="button button-secondary" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
        </div>

        <div style="display:grid; gap:1rem;">
            @forelse ($orders as $order)
                @php($primaryTicket = $order['primary_ticket'])
                <div class="card" style="display:grid; gap:1rem;">
                    <div style="display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                        <div style="display:grid; gap:.45rem;">
                            <div><strong>{{ $primaryTicket->event->name }}</strong></div>
                            <div class="text-muted">{{ $primaryTicket->purchaser_name }} | {{ $primaryTicket->purchaser_email }}</div>
                            <div class="text-muted">Seats: {{ $order['seat_labels'] }}</div>
                        </div>
                        <div style="display:grid; gap:.45rem; text-align:right;">
                            <div><strong>{{ '$'.number_format($order['total_amount_cents'] / 100, 2) }}</strong></div>
                            <div class="text-muted">{{ $primaryTicket->payment_reference }}</div>
                            <div>
                                <span class="badge">{{ $primaryTicket->payment_method_label }}</span>
                                <span class="badge">{{ $primaryTicket->status_label }}</span>
                            </div>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
                        <div>
                            <strong>Submitted</strong>
                            <div class="text-muted">{{ $primaryTicket->submitted_at?->format('M d, Y h:i A') ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <strong>Tickets</strong>
                            <div class="text-muted">{{ $order['tickets']->count() }}</div>
                        </div>
                        <div>
                            <strong>Seat list</strong>
                            <div class="text-muted">{{ $order['seat_labels'] }}</div>
                        </div>
                    </div>

                    <div style="display:flex; gap:1rem; flex-wrap:wrap;">
                        <a class="button button-secondary" href="{{ route('admin.tickets.payment-proof', $primaryTicket) }}" target="_blank">Open screenshot</a>

                        @if ($primaryTicket->status === \App\Models\Ticket::STATUS_PENDING_REVIEW)
                            <form method="POST" action="{{ route('admin.tickets.confirm', $primaryTicket) }}">
                                @csrf
                                <button type="submit" class="button button-primary">Confirm payment</button>
                            </form>

                            <form method="POST" action="{{ route('admin.tickets.reject', $primaryTicket) }}">
                                @csrf
                                <button type="submit" class="button button-secondary" style="border-color:#fca5a5; color:#b91c1c;">Reject payment</button>
                            </form>
                        @endif
                    </div>

                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; min-width:640px;">
                            <thead>
                                <tr style="text-align:left; background:#f8fafc;">
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Ticket code</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Seat</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Amount</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Status</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Issued</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order['tickets'] as $ticket)
                                    <tr>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->ticket_code }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->seat->label ?? 'N/A' }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->amount_formatted }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->status_label }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->issued_at?->format('M d, Y h:i A') ?? 'Pending' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @empty
                <div class="card">
                    No payment submissions yet.
                </div>
            @endforelse
        </div>
    </div>
@endsection
