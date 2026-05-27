<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Event Ticketing' }}</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                body { font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; margin: 0; background: #f8fafc; color: #0f172a; }
                .container { width: min(1120px, calc(100% - 2rem)); margin: 0 auto; }
                .button { display: inline-flex; align-items: center; justify-content: center; padding: 0.75rem 1.25rem; border-radius: 0.75rem; font-weight: 600; text-decoration: none; }
                .button-primary { background: #ec4899; color: white; }
                .button-secondary { background: white; border: 1px solid #d1d5db; color: #111827; }
                .card { background: white; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 16px 40px rgba(15, 23, 42, 0.05); }
                .text-muted { color: #64748b; }
                .badge { display: inline-flex; gap: .4rem; padding: .35rem .75rem; border-radius: 9999px; font-size: .85rem; background: #f8fafc; color: #334155; }
            </style>
        @endif
    </head>
    <body class="bg-slate-50 text-slate-900">
        <div class="container" style="padding: 2rem 0;">
            <header style="display:flex; align-items:center; justify-content:space-between; gap:1rem; margin-bottom:2rem;">
                <div>
                    <a href="{{ route('events.index') }}" style="text-decoration:none; color:#111827;"><h1 style="margin:0; font-size:1.75rem;">Event Ticket Marketplace</h1></a>
                    <p class="text-muted" style="margin:0.5rem 0 0;">Browse events, select seats, complete payment, and receive a digital ticket by email.</p>
                </div>
                <div style="display:flex; gap:.75rem; flex-wrap:wrap; align-items:center;">
                    <a class="button button-secondary" href="{{ route('events.index') }}">Browse events</a>
                    <a class="button button-primary" href="{{ route('user.portal') }}">User portal</a>
                    <a class="button button-secondary" href="{{ route('admin.login.page') }}">Admin panel</a>
                </div>
            </header>

            @if (session('success'))
                <div style="margin-bottom:1rem; padding:1rem; border-radius:0.75rem; background:#ecfdf5; color:#166534; border:1px solid #d1fae5;">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div style="margin-bottom:1rem; padding:1rem; border-radius:0.75rem; background:#fef3c7; color:#92400e; border:1px solid #fde68a;">
                    <strong>There were some problems with your submission.</strong>
                    <ul style="margin:.75rem 0 0; padding-left:1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </body>
</html>
