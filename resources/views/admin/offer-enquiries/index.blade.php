@extends('layouts.admin')

@section('title', 'Offer enquiries')
@section('heading', 'Offer enquiries')
@section('subheading', 'Every enquiry submitted through a public promotion or offer page.')

@section('content')
    <form method="get" action="{{ route('admin.offer-enquiries.index') }}" class="flex flex-wrap items-end gap-2">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, message..." class="a-input w-56" />
        <select name="offer" class="a-input w-52">
            <option value="">All offers</option>
            @foreach ($offers as $offer)
                <option value="{{ $offer->id }}" @selected((string) request('offer') === (string) $offer->id)>{{ \Illuminate\Support\Str::limit($offer->title, 42) }}</option>
            @endforeach
        </select>
        <select name="status" class="a-input w-40">
            <option value="">All statuses</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div>
            <label class="a-label" for="filter-from">From</label>
            <input id="filter-from" type="date" name="from" value="{{ request('from') }}" class="a-input w-40" />
        </div>
        <div>
            <label class="a-label" for="filter-to">To</label>
            <input id="filter-to" type="date" name="to" value="{{ request('to') }}" class="a-input w-40" />
        </div>
        <button class="a-btn a-btn-ghost" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
        @if (request()->hasAny(['q', 'offer', 'status', 'from', 'to']))
            <a href="{{ route('admin.offer-enquiries.index') }}" class="a-btn a-btn-ghost">Reset</a>
        @endif
    </form>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead>
                <tr><th>Contact</th><th>Offer</th><th>Status</th><th>Message</th><th>Received</th><th class="text-right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($enquiries as $enquiry)
                    <tr class="{{ $enquiry->read_at ? '' : 'bg-orange/5' }}">
                        <td>
                            <a href="{{ route('admin.offer-enquiries.show', $enquiry) }}" class="font-semibold hover:text-orange">{{ $enquiry->name() }}</a>
                            <div class="text-[11px] text-muted">{{ $enquiry->email }}</div>
                            <div class="text-[11px] text-muted">{{ $enquiry->phone }}</div>
                        </td>
                        <td>
                            @if ($enquiry->offer)
                                <a href="{{ route('admin.offers.edit', $enquiry->offer) }}" class="font-semibold text-orange hover:underline">{{ \Illuminate\Support\Str::limit($enquiry->offer->title, 42) }}</a>
                                <div class="text-[11px] text-muted">{{ $enquiry->offer->stateLabel() }}</div>
                            @else
                                <span class="text-muted">Offer unavailable</span>
                            @endif
                        </td>
                        <td><span class="a-badge {{ $enquiry->statusClasses() }}">{{ $enquiry->statusLabel() }}</span></td>
                        <td class="max-w-[280px] text-muted">{{ \Illuminate\Support\Str::limit($enquiry->message, 80) ?: '—' }}</td>
                        <td class="whitespace-nowrap text-muted">{{ $enquiry->created_at?->format('j M Y H:i') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.offer-enquiries.show', $enquiry) }}" class="a-btn a-btn-ghost a-btn-sm">Open</a>
                                <form method="post" action="{{ route('admin.offer-enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this offer enquiry?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-muted">No offer enquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="wedo-pagination mt-6">{{ $enquiries->links('pagination.wedo') }}</div>
@endsection
