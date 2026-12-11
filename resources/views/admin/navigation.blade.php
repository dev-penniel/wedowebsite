@extends('layouts.admin')

@section('title', 'Navigation')
@section('heading', 'Navigation')
@section('subheading', 'Header and footer link menus.')

@section('content')
    <div class="grid gap-5 xl:grid-cols-[1fr_340px]">
        <div class="space-y-5">
            @foreach ($locations as $key => $label)
                <div class="admin-card">
                    <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
                        <h2 class="font-display text-base font-semibold">{{ $label }}</h2>
                        <span class="text-[10px] uppercase tracking-wider text-muted">{{ ($items[$key] ?? collect())->count() }} items</span>
                    </div>
                    <div class="divide-y divide-black/5">
                        @forelse ($items[$key] ?? [] as $item)
                            <form method="post" action="{{ route('admin.navigation.update', $item) }}" class="grid items-end gap-3 px-5 py-4 md:grid-cols-[1fr_1.4fr_80px_90px_auto_auto]">
                                @csrf @method('PUT')
                                <div>
                                    <label class="a-label">Label</label>
                                    <input type="text" name="label" value="{{ $item->label }}" class="a-input" required />
                                </div>
                                <div>
                                    <label class="a-label">URL</label>
                                    <input type="text" name="url" value="{{ $item->url }}" class="a-input" required />
                                </div>
                                <div>
                                    <label class="a-label">Order</label>
                                    <input type="number" name="sort_order" value="{{ $item->sort_order }}" min="0" class="a-input" />
                                </div>
                                <div>
                                    <label class="a-label">Target</label>
                                    <select name="target" class="a-input">
                                        <option value="">Same tab</option>
                                        <option value="_blank" @selected($item->target === '_blank')>New tab</option>
                                    </select>
                                </div>
                                <input type="hidden" name="location" value="{{ $key }}" />
                                <input type="hidden" name="is_active" value="1" />
                                <button type="submit" class="a-btn a-btn-ghost a-btn-sm" title="Save"><i class="fa-solid fa-floppy-disk"></i></button>
                                <button type="submit" form="nav-delete-{{ $item->id }}" class="a-btn a-btn-danger a-btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <form id="nav-delete-{{ $item->id }}" method="post" action="{{ route('admin.navigation.destroy', $item) }}" onsubmit="return confirm('Remove this link?')">
                                @csrf @method('DELETE')
                            </form>
                        @empty
                            <div class="px-5 py-6 text-xs text-muted">No links in this menu yet.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-card h-fit p-5">
            <h2 class="font-display text-base font-semibold">Add link</h2>
            <form method="post" action="{{ route('admin.navigation.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="a-label" for="nav-label">Label</label>
                    <input id="nav-label" type="text" name="label" class="a-input" required />
                </div>
                <div>
                    <label class="a-label" for="nav-url">URL</label>
                    <input id="nav-url" type="text" name="url" class="a-input" placeholder="/journal or #services" required />
                </div>
                <div>
                    <label class="a-label" for="nav-location">Menu</label>
                    <select id="nav-location" name="location" class="a-input">
                        @foreach ($locations as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="a-label" for="nav-order">Order</label>
                        <input id="nav-order" type="number" name="sort_order" value="0" min="0" class="a-input" />
                    </div>
                    <div>
                        <label class="a-label" for="nav-target">Target</label>
                        <select id="nav-target" name="target" class="a-input">
                            <option value="">Same tab</option>
                            <option value="_blank">New tab</option>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="is_active" value="1" />
                <button class="a-btn a-btn-orange w-full justify-center" type="submit"><i class="fa-solid fa-plus"></i> Add link</button>
            </form>
        </div>
    </div>
@endsection
