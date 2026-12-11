@extends('layouts.admin')

@section('title', 'Team')
@section('heading', 'Team')
@section('subheading', 'Manage who can access the admin area.')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.users.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> Add team member</a>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Articles</th><th>Last login</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $user->name }}</div>
                            @if ($user->id === auth()->id())
                                <div class="text-[10px] text-orange">You</div>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td><span class="a-badge {{ $user->isAdministrator() ? 'bg-orange-100 text-orange-800' : 'bg-sky-100 text-sky-800' }}">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->posts_count }}</td>
                        <td class="text-muted">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                @if ($user->id !== auth()->id())
                                    <form method="post" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Remove this team member?')">
                                        @csrf @method('DELETE')
                                        <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-muted">No team members yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
