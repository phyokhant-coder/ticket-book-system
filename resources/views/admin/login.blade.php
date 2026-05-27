@extends('layouts.app')

@section('content')
    <div class="card" style="max-width:520px; margin:auto;">
        <h2 style="margin-top:0;">Admin login</h2>
        <p class="text-muted">Use the seeded admin account or your administrator credentials to access the management panel.</p>

        <form method="POST" action="{{ route('admin.login') }}" style="display:grid; gap:1rem; margin-top:1.25rem;">
            @csrf
            <div>
                <label for="email" style="display:block; font-weight:600; margin-bottom:.5rem;">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required style="width:100%; padding:.9rem; border:1px solid #cbd5e1; border-radius:.75rem;">
            </div>
            <div>
                <label for="password" style="display:block; font-weight:600; margin-bottom:.5rem;">Password</label>
                <input id="password" name="password" type="password" required style="width:100%; padding:.9rem; border:1px solid #cbd5e1; border-radius:.75rem;">
            </div>
            <button type="submit" class="button button-primary">Sign in</button>
        </form>
    </div>
@endsection
