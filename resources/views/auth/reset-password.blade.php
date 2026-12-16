@extends('layouts.auth')

@section('title', 'Choose a new password')

@section('content')
    <div class="auth-shell">
        <div class="auth-card">
            <h1 class="font-display text-3xl font-semibold tracking-tight">Choose a new password</h1>
            <p class="mt-2 text-sm leading-6 text-muted">Make it strong — at least 8 characters.</p>

            <form action="{{ route('password.update') }}" method="post" class="mt-8 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}" />

                <div>
                    <label for="email" class="auth-label">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="username" class="auth-input" />
                    @error('email')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="auth-label">New password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" class="auth-input" />
                    @error('password')<p class="auth-error">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="auth-label">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="auth-input" />
                </div>

                <x-button type="submit" variant="primary" block>
                    Reset password <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>
            </form>
        </div>
    </div>
@endsection
