@extends('layouts.app')

@section('content')
    <div style="display:grid; gap:1.5rem;">
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;">Admin dashboard</h2>
                <p class="text-muted" style="margin:.5rem 0 0;">Review event sales, ticket revenue, and seat availability.</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="button button-secondary">Logout</button>
            </form>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:1rem;">
            <div class="card">
                <h3 style="margin-top:0;">Events</h3>
                <p style="font-size:1.75rem; margin:.5rem 0 0;">{{ $eventsCount }}</p>
            </div>
            <div class="card">
                <h3 style="margin-top:0;">Confirmed tickets</h3>
                <p style="font-size:1.75rem; margin:.5rem 0 0;">{{ $confirmedTicketsCount }}</p>
            </div>
            <div class="card">
                <h3 style="margin-top:0;">Pending payments</h3>
                <p style="font-size:1.75rem; margin:.5rem 0 0;">{{ $pendingPaymentsCount }}</p>
            </div>
            <div class="card">
                <h3 style="margin-top:0;">Available seats</h3>
                <p style="font-size:1.75rem; margin:.5rem 0 0;">{{ $availableSeats }}</p>
            </div>
            <div class="card">
                <h3 style="margin-top:0;">Reserved seats</h3>
                <p style="font-size:1.75rem; margin:.5rem 0 0;">{{ $reservedSeats }}</p>
            </div>
        </div>

        <div class="card" style="display:flex; gap:1rem; flex-wrap:wrap;">
            <a class="button button-primary" href="{{ route('admin.events') }}">View events</a>
            <a class="button button-secondary" href="{{ route('admin.tickets') }}">View tickets</a>
        </div>
    </div>
@endsection
