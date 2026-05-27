@extends('layouts.app')

@section('content')
    <div style="display:grid; gap:1.5rem;">
        <div class="card" style="display:flex; justify-content:space-between; align-items:center; gap:1rem; flex-wrap:wrap;">
            <div>
                <h2 style="margin:0;">Event management</h2>
                <p class="text-muted" style="margin:.5rem 0 0;">Monitor seat inventory, event dates, and ticket counts.</p>
            </div>
            <a class="button button-secondary" href="{{ route('admin.dashboard') }}">Back to dashboard</a>
        </div>

        <div style="display:grid; gap:1rem;">
            @forelse ($events as $event)
                <article class="card">
                    <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:1rem; align-items:flex-start;">
                        <div style="flex:1 1 320px;">
                            <h3 style="margin:0 0 .5rem;">{{ $event->name }}</h3>
                            <p class="text-muted" style="margin:0 0 .5rem;">{{ $event->venue }} • {{ $event->starts_at?->format('M d, Y h:i A') ?? 'Date TBD' }}</p>
                            <p style="margin:0 0 .75rem;">{{ $event->description }}</p>
                            <div style="display:flex; flex-wrap:wrap; gap:.75rem;">
                                <span class="badge">{{ $event->seats_count }} seats</span>
                                <span class="badge">{{ $event->tickets_count }} sold</span>
                            </div>
                        </div>
                        <div style="display:flex; gap:1rem; flex-wrap:wrap; align-items:center;">
                            <span class="badge">{{ '$'.number_format($event->ticket_price_cents / 100, 2) }} base</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card">
                    <p>No events are available to manage yet.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
