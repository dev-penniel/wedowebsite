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
    x-effect="document.documentElement.classList.toggle('popup-open', $wire.open); document.body.classList.toggle('popup-open', $wire.open)"
    x-on:ai-popup-submitted.window="window.localStorage.setItem('wedo_chatgpt_submitted', 'true'); setTimeout(() => $wire.close(), 3000)"
    x-on:keydown.escape.window="$wire.open && dismiss()"
>
    <div
        x-show="$wire.open"
        x-cloak
        x-transition.opacity.duration.300ms
        class="popup-overlay fixed inset-0 z-[99999] flex items-center justify-center overflow-y-auto bg-black/70 px-2 py-2 backdrop-blur-sm sm:p-4"
        x-on:click.self="dismiss()"
        role="dialog"
        aria-modal="true"
        aria-label="ChatGPT verification enquiry"
    >
        <div
            x-show="$wire.open"
            x-transition:enter="transition ease-out duration-300"
            class="popup-dialog relative mx-auto flex max-h-[calc(100dvh-1rem)] w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl sm:max-h-[calc(100dvh-2rem)]"
        >
            <button
                type="button"
                x-on:click="dismiss()"
                aria-label="Close popup"
                class="popup-close absolute right-2 top-2 z-40 flex h-10 w-10 items-center justify-center rounded-full bg-white/95 text-2xl leading-none text-ink shadow-lg transition hover:bg-orange hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-orange focus-visible:ring-offset-2 sm:right-4 sm:top-4"
            >
                &times;
            </button>

            <div class="popup-scroll min-h-0 flex-1 overflow-y-auto overscroll-contain">
                <div class="grid min-w-0 md:grid-cols-2">
                    <div class="relative min-h-[180px] bg-[#1A355D] sm:min-h-[240px] md:min-h-[260px]">
                        <img src="{{ media_url(setting('popup.image')) }}" alt="{{ setting('popup.image_alt') }}" class="absolute inset-0 h-full w-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white sm:bottom-6 sm:left-6 sm:right-6">
                            <span class="mb-3 inline-block bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-ink">{{ setting('popup.badge') }}</span>
                            <h2 class="max-w-full break-words text-2xl font-bold leading-tight sm:text-3xl">{{ setting('popup.image_heading') }}</h2>
                        </div>
                    </div>

                    <div class="min-w-0 p-4 sm:p-6 md:p-8">
                        <p class="mb-2 break-words text-xs font-bold uppercase tracking-wider text-orange sm:text-sm">{{ setting('popup.eyebrow') }}</p>
                        <h3 class="mb-3 break-words text-xl font-bold text-ink sm:text-2xl">{{ setting('popup.heading') }}</h3>
                        <p class="mb-5 break-words text-sm leading-relaxed text-gray-600 sm:mb-6">{{ setting('popup.body') }}</p>

                        <form wire:submit="submit" class="space-y-4">
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-semibold text-gray-700">First name *</label>
                                    <input type="text" wire:model="first_name" required autocomplete="given-name" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="First name" />
                                    @error('first_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                                </div>
                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-semibold text-gray-700">Surname *</label>
                                    <input type="text" wire:model="last_name" required autocomplete="family-name" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="Surname" />
                                    @error('last_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-semibold text-gray-700">Business Name *</label>
                                    <input type="text" wire:model="business_name" required autocomplete="organization" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="Business Name" />
                                    @error('business_name')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                                </div>
                                <div class="min-w-0">
                                    <label class="mb-1 block text-xs font-semibold text-gray-700">Website Address</label>
                                    <input type="text" wire:model="website" autocomplete="url" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="https://yourwebsite.com" />
                                    @error('website')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="min-w-0">
                                <label class="mb-1 block text-xs font-semibold text-gray-700">Email address *</label>
                                <input type="email" wire:model="email" required autocomplete="email" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="you@example.com" />
                                @error('email')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="min-w-0">
                                <label class="mb-1 block text-xs font-semibold text-gray-700">Contact number *</label>
                                <input type="tel" wire:model="phone" required autocomplete="tel" class="w-full min-w-0 border border-gray-200 px-3 py-3 text-sm outline-none transition focus:border-orange" placeholder="+27 00 000 0000" />
                                @error('phone')<span class="text-xs text-red-600">{{ $message }}</span>@enderror
                            </div>

                            <div class="hidden" aria-hidden="true">
                                <label>Leave this field empty
                                    <input type="text" wire:model="website_check" tabindex="-1" autocomplete="off" />
                                </label>
                            </div>

                            @if ($message)
                                <p class="break-words text-xs {{ $success ? 'text-green-700' : 'text-red-600' }}" role="status">{{ $message }}</p>
                            @endif

                            <button type="submit" class="button button-orange w-full" wire:loading.attr="disabled" wire:target="submit">
                                <span wire:loading.remove wire:target="submit">{{ setting('popup.cta') }}</span>
                                <span wire:loading wire:target="submit">Submitting…</span>
                            </button>
                        </form>

                        <p class="mt-4 break-words text-center text-[11px] text-gray-400">{{ setting('popup.privacy') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
