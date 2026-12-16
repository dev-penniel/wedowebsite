@extends('layouts.auth')

@section('title', 'Sign in')

@section('content')
    <div class="auth-shell">
        <div class="auth-card">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-[.18em] text-muted hover:text-orange">
                ← {{ setting('site.name') }}
            </a>

            <h1 class="mt-8 font-display text-3xl font-semibold tracking-tight">Welcome back</h1>
            <p class="mt-2 text-sm leading-6 text-muted">Sign in to manage content, enquiries and analytics.</p>

            @if (session('status'))
                <div class="mt-5 border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-800">{{ session('status') }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="post" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="auth-label">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="auth-input" />
                    @error('email')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="auth-label">Password</label>
                        <a href="{{ route('password.request') }}" class="text-[11px] text-muted hover:text-orange">Forgot password?</a>
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password" class="auth-input" />
                    @error('password')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 accent-orange" />
                    Remember me on this device
                </label>

                <x-button type="submit" variant="primary" block>
                    Sign in <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>
            </form>
        </div>
    </div>
@endsection
