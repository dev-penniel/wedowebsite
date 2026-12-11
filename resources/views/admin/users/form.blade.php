@extends('layouts.admin')

@section('title', $user->exists ? 'Edit team member' : 'Add team member')
@section('heading', $user->exists ? 'Edit team member' : 'Add team member')

@section('content')
    <form method="post" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="admin-card max-w-3xl p-6">
        @csrf
        @if ($user->exists) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="name">Full name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="a-input" />
            </div>
            <div>
                <label class="a-label" for="email">Email address</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="a-input" />
            </div>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="role">Role</label>
                <select id="role" name="role" class="a-input">
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor — content & leads</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Owner — full access</option>
                </select>
            </div>
            <div>
                <label class="a-label" for="password">{{ $user->exists ? 'New password (optional)' : 'Password' }}</label>
                <input id="password" type="password" name="password" class="a-input" @required(! $user->exists) autocomplete="new-password" />
            </div>
        </div>

        <div class="mt-4">
            <label class="a-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="a-input" @required(! $user->exists) autocomplete="new-password" />
        </div>

        <div class="mt-4">
            <label class="a-label" for="bio">Bio</label>
            <textarea id="bio" name="bio" rows="4" class="a-input" placeholder="Shown on the author page and article bylines.">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="mt-6 flex gap-2">
            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save team member</button>
            <a href="{{ route('admin.users.index') }}" class="a-btn a-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
