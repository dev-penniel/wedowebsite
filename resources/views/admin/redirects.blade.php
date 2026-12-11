@extends('layouts.admin')

@section('title', 'Redirects')
@section('heading', 'Redirects')
@section('subheading', 'Keep old URLs working and fix broken links.')

@section('content')
    <div class="grid gap-5 xl:grid-cols-[1fr_340px]">
        <div class="admin-card overflow-x-auto">
            <table class="a-table">
                <thead><tr><th>From</th><th>To</th><th>Code</th><th>Hits</th><th>Active</th><th class="text-right">Actions</th></tr></thead>
                <tbody>
                    @forelse ($redirects as $redirect)
                        <tr>
                            <form id="redirect-{{ $redirect->id }}" method="post" action="{{ route('admin.redirects.update', $redirect) }}">
                                @csrf @method('PUT')
                                <td><input type="text" name="from_path" value="{{ $redirect->from_path }}" class="a-input min-w-[150px]" required /></td>
                                <td><input type="text" name="to_path" value="{{ $redirect->to_path }}" class="a-input min-w-[180px]" required /></td>
                                <td>
                                    <select name="status_code" class="a-input w-24">
                                        @foreach ([301, 302, 307, 308] as $code)
                                            <option value="{{ $code }}" @selected($redirect->status_code === $code)>{{ $code }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>{{ number_format($redirect->hits) }}</td>
                                <td>
                                    <input type="hidden" name="is_active" value="0" />
                                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-orange" @checked($redirect->is_active) />
                                </td>
                            </form>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <button type="submit" form="redirect-{{ $redirect->id }}" class="a-btn a-btn-ghost a-btn-sm" title="Save"><i class="fa-solid fa-floppy-disk"></i></button>
                                    <form method="post" action="{{ route('admin.redirects.destroy', $redirect) }}" onsubmit="return confirm('Delete this redirect?')">
                                        @csrf @method('DELETE')
                                        <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-12 text-center text-muted">No redirects configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admin-card h-fit p-5">
            <h2 class="font-display text-base font-semibold">Add redirect</h2>
            <form method="post" action="{{ route('admin.redirects.store') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="a-label" for="from_path">From path</label>
                    <input id="from_path" type="text" name="from_path" class="a-input" placeholder="/old-page" required />
                </div>
                <div>
                    <label class="a-label" for="to_path">To path or URL</label>
                    <input id="to_path" type="text" name="to_path" class="a-input" placeholder="/new-page" required />
                </div>
                <div>
                    <label class="a-label" for="status_code">Status code</label>
                    <select id="status_code" name="status_code" class="a-input">
                        <option value="301">301 — Permanent</option>
                        <option value="302">302 — Temporary</option>
                        <option value="307">307 — Temporary (method preserved)</option>
                        <option value="308">308 — Permanent (method preserved)</option>
                    </select>
                </div>
                <input type="hidden" name="is_active" value="1" />
                <button class="a-btn a-btn-orange w-full justify-center" type="submit"><i class="fa-solid fa-plus"></i> Add redirect</button>
            </form>
        </div>
    </div>
@endsection
