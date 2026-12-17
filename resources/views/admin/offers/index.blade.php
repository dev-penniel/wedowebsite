@extends('layouts.admin')

@section('title', 'Promotions & Offers')
@section('heading', 'Promotions & Offers')
@section('subheading', 'Create and manage public offers, promotions and their validity dates.')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="get" action="{{ route('admin.offers.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search offers..." class="a-input w-52" />
            <select name="status" class="a-input w-40">
                <option value="">All statuses</option>
                @foreach ($states as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="category" class="a-input w-44">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="a-btn a-btn-ghost" type="submit" title="Filter"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.offer-categories.index') }}" class="a-btn a-btn-ghost"><i class="fa-solid fa-layer-group"></i> Categories</a>
            <a href="{{ route('admin.offers.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New offer</a>
        </div>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead>
                <tr>
                    <th>Offer</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Validity</th>
                    <th>Enquiries</th>
                    <th>Updated</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($offers as $offer)
                    <tr>
                        <td>
                            <a href="{{ route('admin.offers.edit', $offer) }}" class="font-semibold hover:text-orange">{{ $offer->title }}</a>
                            <div class="text-[11px] text-muted">/offers/{{ $offer->slug }}</div>
                        </td>
                        <td class="text-muted">{{ $offer->category?->name ?? 'Uncategorised' }}</td>
                        <td><span class="a-badge {{ $offer->stateClasses() }}">{{ $offer->stateLabel() }}</span></td>
                        <td class="whitespace-nowrap text-[11px] text-muted">
                            @if ($offer->starts_at || $offer->expires_at)
                                <div>From: {{ $offer->starts_at?->format('j M Y H:i') ?? 'Immediately' }}</div>
                                <div>To: {{ $offer->expires_at?->format('j M Y H:i') ?? 'No expiry' }}</div>
                            @else
                                No date limits
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.offer-enquiries.index', ['offer' => $offer->id]) }}" class="font-semibold text-orange hover:underline">{{ $offer->enquiries_count }}</a>
                        </td>
                        <td class="whitespace-nowrap text-muted">{{ $offer->updated_at?->format('j M Y H:i') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                @if ($offer->isLive())
                                    <a href="{{ $offer->url() }}" target="_blank" rel="noopener" class="a-btn a-btn-ghost a-btn-sm" title="View public page"><i class="fa-solid fa-eye"></i></a>
                                @endif
                                <form method="post" action="{{ route('admin.offers.toggle', $offer) }}">
                                    @csrf
                                    <button class="a-btn a-btn-ghost a-btn-sm" title="{{ $offer->is_published ? 'Unpublish' : 'Publish' }}">
                                        <i class="fa-solid {{ $offer->is_published ? 'fa-pause' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.offers.edit', $offer) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                @if ($offer->enquiries_count > 0)
                                    <button class="a-btn a-btn-danger a-btn-sm cursor-not-allowed opacity-40" type="button" disabled title="Offers with enquiries cannot be deleted. Unpublish instead."><i class="fa-solid fa-lock"></i></button>
                                @else
                                    <form method="post" action="{{ route('admin.offers.destroy', $offer) }}" onsubmit="return confirm('Delete this offer permanently?')">
                                        @csrf @method('DELETE')
                                        <button class="a-btn a-btn-danger a-btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-muted">No offers found. <a href="{{ route('admin.offers.create') }}" class="text-orange">Create your first offer</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="wedo-pagination mt-6">{{ $offers->links('pagination.wedo') }}</div>
@endsection
