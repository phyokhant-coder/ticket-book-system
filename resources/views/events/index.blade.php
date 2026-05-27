@extends('layouts.app')

@section('content')
    <div style="display:grid; gap:1.5rem;">
        @forelse ($events as $event)
            <article class="card">
                <div style="display:flex; flex-wrap:wrap; align-items:flex-start; gap:1rem; justify-content:space-between;">
                    <div style="flex:1 1 320px;">
                        <h2 style="margin:0 0 .5rem; font-size:1.5rem;">{{ $event->name }}</h2>
                        <p class="text-muted" style="margin:0 0 1rem;">{{ $event->venue }} • {{ $event->starts_at?->format('M d, Y h:i A') ?? 'Date TBD' }}</p>
                        <p style="margin:0 0 1rem;">{{ $event->description }}</p>
                        <div style="display:flex; gap:.75rem; flex-wrap:wrap;">
                            <span class="badge">{{ $event->seats_count }} seats</span>
                            <span class="badge">{{ $event->tickets_count }} sold</span>
                            <span class="badge">Starting {{ '$'.number_format($event->ticket_price_cents / 100, 2) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:1rem;">
                        <a class="button button-primary" href="{{ route('events.show', $event) }}">Select seats</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="card">
                <p>No events are available yet. Check back soon.</p>
            </div>
        @endforelse
    </div>
@endsection
