@extends('layouts.app')

@section('content')
    <div class="card" style="max-width:920px; margin:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;">User portal</h2>
                <p class="text-muted" style="margin:.5rem 0 0;">Search your purchases by email and review all event tickets issued to you.</p>
            </div>
            <a class="button button-secondary" href="{{ route('events.index') }}">Browse events</a>
        </div>

        <form method="GET" action="{{ route('user.portal') }}" style="display:grid; gap:1rem; margin-top:1.5rem;">
            <div>
                <label for="email" style="display:block; font-weight:600; margin-bottom:.5rem;">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email ?? '') }}" required placeholder="you@example.com" style="width:100%; padding:.9rem; border:1px solid #cbd5e1; border-radius:.75rem;" />
            </div>
            <button type="submit" class="button button-primary">Find my tickets</button>
        </form>

        @if(isset($email))
            <div style="margin-top:1.5rem;">
                <p class="text-muted">Search results for <strong>{{ $email }}</strong>.</p>
                @if($tickets->isEmpty())
                    <div class="card" style="margin-top:1rem;">
                        <p>No tickets were found for this email address yet.</p>
                    </div>
                @else
                    <div style="overflow-x:auto; margin-top:1rem;">
                        <table style="width:100%; border-collapse:collapse; min-width:720px;">
                            <thead>
                                <tr style="text-align:left; background:#f8fafc;">
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Ticket code</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Event</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Seat</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Payment</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Status</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Amount</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">Updated</th>
                                    <th style="padding:1rem; border-bottom:1px solid #e2e8f0;">QR</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tickets as $ticket)
                                    <tr>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->ticket_code }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->event->name }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->seat->label ?? 'N/A' }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->payment_method_label }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->status_label }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ $ticket->amount_formatted }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">{{ ($ticket->confirmed_at ?? $ticket->submitted_at ?? $ticket->created_at)?->format('M d, Y h:i A') ?? 'N/A' }}</td>
                                        <td style="padding:1rem; border-bottom:1px solid #e2e8f0;">
                                            @if($ticket->isConfirmed())
                                                <a class="button button-secondary" href="{{ route('tickets.qr', $ticket) }}" target="_blank">Open QR</a>
                                            @else
                                                <span class="text-muted">Waiting for admin</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection
