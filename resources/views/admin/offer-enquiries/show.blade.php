@extends('layouts.admin')

@section('title', 'Offer enquiry')
@section('heading', 'Offer enquiry')
@section('subheading', 'Received '.$enquiry->created_at?->format('j F Y, H:i'))

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('admin.offer-enquiries.index') }}" class="text-[11px] font-semibold text-muted hover:text-orange"><i class="fa-solid fa-arrow-left"></i> All offer enquiries</a>
        @if ($enquiry->offer)
            <a href="{{ route('admin.offers.edit', $enquiry->offer) }}" class="text-[11px] font-semibold text-orange hover:underline">Edit offer</a>
        @endif
    </div>

    <div class="grid gap-5 xl:grid-cols-[1fr_340px]">
        <div class="space-y-5">
            <div class="admin-card p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 class="font-display text-2xl font-semibold tracking-tight">{{ $enquiry->name() }}</h1>
                        <div class="mt-1 text-sm text-muted">{{ $enquiry->offer?->title ?? 'Offer unavailable' }}</div>
                    </div>
                    <span class="a-badge {{ $enquiry->statusClasses() }}">{{ $enquiry->statusLabel() }}</span>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="border border-black/10 p-4">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Email</div>
                        <a href="mailto:{{ $enquiry->email }}" class="mt-1 block text-sm font-semibold text-orange">{{ $enquiry->email }}</a>
                    </div>
                    <div class="border border-black/10 p-4">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Phone</div>
                        <a href="tel:{{ $enquiry->phone }}" class="mt-1 block text-sm font-semibold">{{ $enquiry->phone }}</a>
                    </div>
                    <div class="border border-black/10 p-4 sm:col-span-2">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Related offer</div>
                        @if ($enquiry->offer)
                            <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                                <a href="{{ route('admin.offers.edit', $enquiry->offer) }}" class="text-sm font-semibold text-orange hover:underline">{{ $enquiry->offer->title }}</a>
                                <span class="a-badge {{ $enquiry->offer->stateClasses() }}">{{ $enquiry->offer->stateLabel() }}</span>
                                @if ($enquiry->offer->isLive())
                                    <a href="{{ $enquiry->offer->url() }}" target="_blank" rel="noopener" class="text-[11px] font-semibold text-muted hover:text-orange">View page <i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                                @endif
                            </div>
                            <div class="mt-1 text-[11px] text-muted">{{ $enquiry->offer->validityText() }}</div>
                        @else
                            <div class="mt-1 text-sm">Offer unavailable</div>
                        @endif
                    </div>
                </div>

                @if ($enquiry->message)
                    <div class="mt-6">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Enquiry message</div>
                        <div class="mt-2 whitespace-pre-line text-sm leading-7">{{ $enquiry->message }}</div>
                    </div>
                @endif
            </div>

            <div class="admin-card p-6">
                <h2 class="font-display text-base font-semibold">Status &amp; internal notes</h2>
                <form method="post" action="{{ route('admin.offer-enquiries.update', $enquiry) }}" class="mt-4">
                    @csrf @method('PUT')
                    <label class="a-label" for="admin_notes">Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="a-input" placeholder="Notes for your team...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>

                    <div class="mt-4 grid gap-3 sm:grid-cols-[220px_1fr]">
                        <div>
                            <label class="a-label" for="status">Status</label>
                            <select id="status" name="status" class="a-input">
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected($enquiry->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Activity</h2>
                <div class="mt-4 space-y-3 text-[11px]">
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">Received</span><span>{{ $enquiry->created_at?->format('j M Y H:i') }}</span></div>
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">First read</span><span>{{ $enquiry->read_at?->format('j M Y H:i') ?? '—' }}</span></div>
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">Source</span><span>{{ $enquiry->source ?: '—' }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Status</span><span class="font-semibold">{{ $enquiry->statusLabel() }}</span></div>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Quick actions</h2>
                <div class="mt-4 space-y-2">
                    <a href="mailto:{{ $enquiry->email }}?subject=Re: {{ $enquiry->offer?->title ?? 'Your offer enquiry' }}" class="a-btn a-btn-primary w-full justify-center"><i class="fa-solid fa-reply"></i> Reply by email</a>
                    @foreach (['contacted', 'converted', 'closed'] as $quickStatus)
                        <form method="post" action="{{ route('admin.offer-enquiries.update', $enquiry) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="{{ $quickStatus }}" />
                            <input type="hidden" name="admin_notes" value="{{ $enquiry->admin_notes }}" />
                            <button class="a-btn a-btn-ghost w-full justify-center"><i class="fa-solid fa-check"></i> Mark as {{ $statuses[$quickStatus] ?? $quickStatus }}</button>
                        </form>
                    @endforeach
                    <form method="post" action="{{ route('admin.offer-enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this offer enquiry permanently?')">
                        @csrf @method('DELETE')
                        <button class="a-btn a-btn-danger w-full justify-center"><i class="fa-solid fa-trash"></i> Delete enquiry</button>
                    </form>
                </div>
            </div>

            <div class="admin-card p-5 text-[11px] leading-6 text-muted">
                <strong class="text-ink">Privacy note:</strong> only the information the visitor submitted is stored. IP addresses are hashed, never stored raw.
            </div>
        </div>
    </div>
@endsection
