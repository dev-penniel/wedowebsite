@php
    $delay = max(0, (int) setting('popup.delay', 2)) * 1000;
@endphp

<div
    x-data="{
        init() {
            if (window.localStorage.getItem('wedo_chatgpt_submitted')) return;
            const dismissed = Number(window.localStorage.getItem('wedo_chatgpt_dismissed') || 0);
            if (Date.now() - dismissed < 86400000) return;
            setTimeout(() => $wire.show(), {{ $delay }});
        },
        dismiss() {
            window.localStorage.setItem('wedo_chatgpt_dismissed', Date.now().toString());
            $wire.close();
        }
    }"
    x-on:ai-popup-submitted.window="window.localStorage.setItem('wedo_chatgpt_submitted', 'true'); setTimeout(() => $wire.close(), 3000)"
    x-on:keydown.escape.window="$wire.open && dismiss()"
>
    <div
        x-show="$wire.open"
        x-cloak
        x-transition.opacity.duration.300ms
        class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        x-on:click.self="dismiss()"
        role="dialog"
        aria-modal="true"
        aria-label="ChatGPT verification enquiry"
    >
        <div
            x-show="$wire.open"
            x-transition:enter="transition ease-out duration-300"
            class="relative w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl"
        >
            <button
                type="button"
                x-on:click="dismiss()"
                aria-label="Close popup"
                class="absolute right-4 top-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-xl text-gray-800 shadow transition hover:bg-orange hover:text-white"
            >
                &times;
            </button>

            <div class="grid md:grid-cols-2">
                <div class="relative min-h-[260px] bg-[#171717]">
                    <img src="{{ media_url(setting('popup.image')) }}" alt="{{ setting('popup.image_alt') }}" class="absolute inset-0 h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 text-white">
                        <span class="mb-3 inline-block bg-orange px-3 py-1 text-xs font-bold uppercase tracking-wider">{{ setting('popup.badge') }}</span>
                        <h2 class="text-3xl font-bold leading-tight">{{ setting('popup.image_heading') }}</h2>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <p class="mb-2 text-sm font-bold uppercase tracking-wider text-orange">{{ setting('popup.eyebrow') }}</p>
                    <h3 class="mb-3 text-2xl font-bold text-ink">{{ setting('popup.heading') }}</h3>
                    <p class="mb-6 text-sm leading-relaxed text-gray-600">{{ setting('popup.body') }}</p>

                    <form wire:submit="submit" class="space-y-4">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">First name *</label>
                                <input type="text" wire:model="first_name" required autocomplete="given-name" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="First name" />
                                @error('first_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">Surname *</label>
                                <input type="text" wire:model="last_name" required autocomplete="family-name" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="Surname" />
                                @error('last_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">Business Name *</label>
                                <input type="text" wire:model="business_name" required autocomplete="organization" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="Business Name" />
                                @error('business_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-gray-700">Website Address</label>
                                <input type="text" wire:model="website" autocomplete="url" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="https://yourwebsite.com" />
                                @error('website')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Email address *</label>
                            <input type="email" wire:model="email" required autocomplete="email" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="you@example.com" />
                            @error('email')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-gray-700">Contact number *</label>
                            <input type="tel" wire:model="phone" required autocomplete="tel" class="w-full border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="+27 00 000 0000" />
                            @error('phone')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                        </div>

                        <div class="hidden" aria-hidden="true">
                            <label>Leave this field empty
                                <input type="text" wire:model="website_check" tabindex="-1" autocomplete="off" />
                            </label>
                        </div>

                        @if ($message)
                            <p class="text-xs {{ $success ? 'text-green-700' : 'text-red-600' }}" role="status">{{ $message }}</p>
                        @endif

                        <button type="submit" class="button button-orange" wire:loading.attr="disabled" wire:target="submit">
                            <span wire:loading.remove wire:target="submit">{{ setting('popup.cta') }}</span>
                            <span wire:loading wire:target="submit">Submitting…</span>
                        </button>
                    </form>

                    <p class="mt-4 text-center text-[11px] text-gray-400">{{ setting('popup.privacy') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
