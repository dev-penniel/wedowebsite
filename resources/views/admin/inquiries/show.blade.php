@extends('layouts.admin')

@section('title', 'Enquiry')
@section('heading', $inquiry->typeLabel())
@section('subheading', 'Received '.$inquiry->created_at?->format('j F Y, H:i'))

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.inquiries.index') }}" class="text-[11px] font-semibold text-muted hover:text-orange">← All enquiries</a>
    </div>

    <div class="grid gap-5 xl:grid-cols-[1fr_340px]">
        <div class="space-y-5">
            <div class="admin-card p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 class="font-display text-2xl font-semibold tracking-tight">{{ $inquiry->name() }}</h1>
                        <div class="mt-1 text-sm text-muted">{{ $inquiry->company ?: 'Individual enquiry' }}</div>
                    </div>
                    <div class="flex gap-2">
                        <span class="a-badge {{ $inquiry->typeClasses() }}">{{ $inquiry->typeLabel() }}</span>
                        <span class="a-badge {{ $inquiry->statusClasses() }}">{{ ucfirst($inquiry->status) }}</span>
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="border border-black/10 p-4">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Email</div>
                        <a href="mailto:{{ $inquiry->email }}" class="mt-1 block text-sm font-semibold text-orange">{{ $inquiry->email }}</a>
                    </div>
                    <div class="border border-black/10 p-4">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Phone</div>
                        <a href="tel:{{ $inquiry->phone }}" class="mt-1 block text-sm font-semibold">{{ $inquiry->phone ?: '—' }}</a>
                    </div>
                    <div class="border border-black/10 p-4 sm:col-span-2">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Website</div>
                        @if ($inquiry->website)
                            <a href="{{ $inquiry->website }}" target="_blank" rel="noopener noreferrer" class="mt-1 block break-all text-sm font-semibold text-orange">{{ $inquiry->website }}</a>
                        @else
                            <div class="mt-1 text-sm">—</div>
                        @endif
                    </div>
                </div>

                @if ($inquiry->message)
                    <div class="mt-6">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Message</div>
                        <div class="mt-2 whitespace-pre-line text-sm leading-7">{{ $inquiry->message }}</div>
                    </div>
                @endif

                @if (! empty($inquiry->data))
                    <div class="mt-6">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Form details</div>
                        <div class="mt-3 divide-y divide-black/5 border border-black/10">
                            @foreach ($inquiry->data as $key => $value)
                                @if (filled($value))
                                    <div class="grid gap-1 px-4 py-3 sm:grid-cols-[180px_1fr]">
                                        <div class="text-[11px] font-semibold uppercase tracking-wide text-muted">{{ str_replace('_', ' ', $key) }}</div>
                                        <div class="whitespace-pre-line text-sm">{{ is_array($value) ? implode(', ', $value) : $value }}</div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="admin-card p-6">
                <h2 class="font-display text-base font-semibold">Internal notes</h2>
                <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}" class="mt-4">
                    @csrf @method('PUT')
                    <label class="a-label" for="admin_notes">Notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="a-input" placeholder="Notes for your team…">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>

                    <div class="mt-4 grid gap-3 sm:grid-cols-[200px_1fr]">
                        <div>
                            <label class="a-label" for="status">Status</label>
                            <select id="status" name="status" class="a-input">
                                @foreach (['new' => 'New', 'read' => 'Read', 'replied' => 'Replied', 'archived' => 'Archived'] as $value => $label)
                                    <option value="{{ $value }}" @selected($inquiry->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Activity</h2>
                <div class="mt-4 space-y-3 text-[11px]">
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">Received</span><span>{{ $inquiry->created_at?->format('j M Y H:i') }}</span></div>
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">First read</span><span>{{ $inquiry->read_at?->format('j M Y H:i') ?? '—' }}</span></div>
                    <div class="flex justify-between border-b border-black/5 pb-2"><span class="text-muted">Replied</span><span>{{ $inquiry->replied_at?->format('j M Y H:i') ?? '—' }}</span></div>
                    <div class="flex justify-between"><span class="text-muted">Source</span><span>{{ $inquiry->source ?: '—' }}</span></div>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Quick actions</h2>
                <div class="mt-4 space-y-2">
                    <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ $inquiry->typeLabel() }} enquiry" class="a-btn a-btn-primary w-full justify-center"><i class="fa-solid fa-reply"></i> Reply by email</a>
                    <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}">
                        @csrf @method('PUT')
                        <input type="hidden" name="status" value="replied" />
                        <input type="hidden" name="admin_notes" value="{{ $inquiry->admin_notes }}" />
                        <button class="a-btn a-btn-ghost w-full justify-center"><i class="fa-solid fa-check"></i> Mark as replied</button>
                    </form>
                    <form method="post" action="{{ route('admin.inquiries.destroy', $inquiry) }}" onsubmit="return confirm('Delete this enquiry permanently?')">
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
