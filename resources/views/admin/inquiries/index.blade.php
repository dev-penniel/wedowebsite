@extends('layouts.admin')

@section('title', 'Enquiries')
@section('heading', 'Enquiries')
@section('subheading', 'Every lead submitted through the website.')

@section('content')
    <form method="get" action="{{ route('admin.inquiries.index') }}" class="flex flex-wrap items-end gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, company…" class="a-input w-64" />
        <select name="type" class="a-input w-44">
            <option value="">All types</option>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="a-input w-40">
            <option value="">All statuses</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="a-btn a-btn-ghost" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
    </form>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Contact</th><th>Type</th><th>Status</th><th>Message</th><th>Received</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($inquiries as $inquiry)
                    <tr class="{{ $inquiry->read_at ? '' : 'bg-orange/5' }}">
                        <td>
                            <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="font-semibold hover:text-orange">{{ $inquiry->name() }}</a>
                            <div class="text-[11px] text-muted">{{ $inquiry->email }}</div>
                            @if ($inquiry->company)
                                <div class="text-[11px] text-muted">{{ $inquiry->company }}</div>
                            @endif
                        </td>
                        <td><span class="a-badge {{ $inquiry->typeClasses() }}">{{ $inquiry->typeLabel() }}</span></td>
                        <td><span class="a-badge {{ $inquiry->statusClasses() }}">{{ ucfirst($inquiry->status) }}</span></td>
                        <td class="max-w-[260px] text-muted">{{ \Illuminate\Support\Str::limit($inquiry->message ?: ($inquiry->data['challenge'] ?? ''), 70) ?: '—' }}</td>
                        <td class="whitespace-nowrap text-muted">{{ $inquiry->created_at?->format('j M Y H:i') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="a-btn a-btn-ghost a-btn-sm">Open</a>
                                <form method="post" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Delete this enquiry?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-muted">No enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="wedo-pagination mt-6">{{ $inquiries->links('pagination.wedo') }}</div>
@endsection
