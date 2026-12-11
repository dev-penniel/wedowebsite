@extends('layouts.admin')

@section('title', 'Settings')
@section('heading', 'Settings')
@section('subheading', $definition['description'] ?? 'Manage site content and configuration.')

@section('content')
    @php
        $groupKey = $group;
        $groups = config('wedo.settings');
    @endphp

    <div class="grid gap-5 xl:grid-cols-[220px_1fr]">
        <aside class="admin-card h-fit p-2">
            @foreach ($groups as $key => $groupDefinition)
                <a
                    href="{{ route('admin.settings.edit', $key) }}"
                    class="block rounded-md px-3 py-2 text-xs font-semibold {{ $groupKey === $key ? 'bg-orange/10 text-orange' : 'text-muted hover:bg-black/5' }}"
                >
                    {{ $groupDefinition['label'] }}
                </a>
            @endforeach
        </aside>

        <form method="post" action="{{ route('admin.settings.update', $groupKey) }}" enctype="multipart/form-data" class="admin-card p-6">
            @csrf @method('PUT')

            <div class="grid gap-6 md:grid-cols-2">
                @foreach ($definition['fields'] as $field)
                    @php($key = $field['key'])
                    @php($type = $field['type'] ?? 'text')
                    @php($value = old('settings.'.$key, $values[$key] ?? ''))

                    <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}">
                        <label class="a-label" for="setting-{{ $key }}">{{ $field['label'] }}</label>

                        @if ($type === 'textarea')
                            <textarea id="setting-{{ $key }}" name="settings[{{ $key }}]" rows="3" class="a-input">{{ $value }}</textarea>
                        @elseif ($type === 'toggle')
                            <label class="mt-1 flex items-center gap-2 text-xs">
                                <input type="hidden" name="settings[{{ $key }}]" value="0" />
                                <input type="checkbox" name="settings[{{ $key }}]" value="1" class="h-4 w-4 accent-orange" @checked((bool) $value) />
                                Enabled
                            </label>
                        @elseif ($type === 'number')
                            <input id="setting-{{ $key }}" type="number" min="0" name="settings[{{ $key }}]" value="{{ $value }}" class="a-input" />
                        @elseif ($type === 'image')
                            <div class="flex items-start gap-3">
                                @if ($value)
                                    <img src="{{ media_url($value) }}" alt="" class="h-16 w-24 border border-black/10 object-cover" />
                                @endif
                                <div class="flex-1">
                                    <input id="setting-{{ $key }}" type="text" name="settings[{{ $key }}]" value="{{ $value }}" class="a-input" placeholder="media/… or images/…" />
                                    <input type="file" name="uploads[{{ $key }}]" accept="image/*" class="a-input mt-2" />
                                </div>
                            </div>
                        @else
                            <input id="setting-{{ $key }}" type="text" name="settings[{{ $key }}]" value="{{ $value }}" class="a-input" />
                        @endif

                        @if (! empty($field['help']))
                            <p class="mt-1 text-[10px] text-muted">{{ $field['help'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center gap-2 border-t border-black/5 pt-5">
                <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save settings</button>
                <a href="{{ route('home') }}" target="_blank" class="a-btn a-btn-ghost">Preview site</a>
            </div>
        </form>
    </div>
@endsection
