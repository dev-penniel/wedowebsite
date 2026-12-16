<div class="form-panel" data-reveal>
    <form wire:submit="submit" novalidate>
        <div class="mb-10">
            <div class="mb-3 flex items-center justify-between">
                <span class="text-sm font-semibold text-gray-900">
                    {{ ['About You', 'Digital Presence', 'Growth Goals'][$step - 1] }}
                </span>
                <span class="text-sm text-gray-500">Step {{ $step }} of {{ $totalSteps }}</span>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2">
                @for ($i = 1; $i <= $totalSteps; $i++)
                    <div class="h-1 rounded-full transition-colors {{ $step >= $i ? 'bg-black' : 'bg-gray-200' }}"></div>
                @endfor
            </div>
        </div>

        @if ($step === 1)
            <div>
                <div class="mb-7">
                    <h3 class="text-2xl font-semibold text-gray-900">Request A Digital Audit Overview</h3>
                    <p class="mt-2 text-sm text-gray-500">Start with your contact details and business website.</p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <label class="field">
                        <span>First Name <b>*</b></span>
                        <input type="text" wire:model="first_name" autocomplete="given-name" placeholder="Your first name" required />
                        @error('first_name')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field">
                        <span>Last Name <b>*</b></span>
                        <input type="text" wire:model="last_name" autocomplete="family-name" placeholder="Your last name" required />
                        @error('last_name')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field">
                        <span>Work Email <b>*</b></span>
                        <input type="email" wire:model="email" autocomplete="email" placeholder="you@company.com" required />
                        @error('email')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field">
                        <span>Phone Number</span>
                        <input type="tel" wire:model="phone" autocomplete="tel" placeholder="+27 00 000 0000" />
                        @error('phone')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field md:col-span-2">
                        <span>Website URL <b>*</b></span>
                        <input type="url" wire:model="website" placeholder="https://yourwebsite.com" required />
                        @error('website')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>
                </div>

                <div class="hidden" aria-hidden="true">
                    <label>Leave this field empty
                        <input type="text" wire:model="website_check" tabindex="-1" autocomplete="off" />
                    </label>
                </div>
            </div>
        @elseif ($step === 2)
            <div>
                <div class="mb-7">
                    <h3 class="text-2xl font-semibold text-gray-900">Your digital presence.</h3>
                    <p class="mt-2 text-sm text-gray-500">Help us understand where your business exists online and who you're competing with.</p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                    <label class="field">
                        <span>Social Media Links</span>
                        <textarea wire:model="social_links" rows="4" placeholder="Paste your social media profile links here. One link per line."></textarea>
                        <small>Instagram, Facebook, LinkedIn, TikTok, X, YouTube, etc.</small>
                        @error('social_links')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field">
                        <span>Top 5 Competitors</span>
                        <textarea wire:model="competitors" rows="4" placeholder="https://competitor1.com&#10;https://competitor2.com&#10;https://competitor3.com"></textarea>
                        <small>Share up to 5 competitor website URLs to help us understand your competitive landscape.</small>
                        @error('competitors')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>
                </div>
            </div>
        @else
            <div>
                <div class="mb-7">
                    <h3 class="text-2xl font-semibold text-gray-900">Where do you want to grow?</h3>
                    <p class="mt-2 text-sm text-gray-500">Tell us what you're looking to achieve and where you need support.</p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                    <div class="field service-field" role="group" aria-labelledby="audit-services-label">
                        <span id="audit-services-label">Services <b>*</b></span>
                        <small>Select every service you need — we can bundle them.</small>

                        <div class="service-options">
                            @foreach ([
                                '01. AI Search & ChatGPT Business Profile',
                                '02. Digital & Website Health Checkups',
                                '03. Domain, Secure Hosting & Turnkey Launch',
                                '04. Website Design, Care & Public Relations',
                                '05. Google Search & High-Intent Content',
                                '06. Custom Software & Business Automation',
                                '07. Live Dashboards, Integration & Ongoing Tech Support',
                                '08. All Services',
                            ] as $goal)
                                <label class="service-option" wire:key="service-{{ $loop->index }}">
                                    <input type="checkbox" wire:model="growth_goals" value="{{ $goal }}" />
                                    <span class="service-option__check" aria-hidden="true"></span>
                                    <span class="service-option__label">{{ $goal }}</span>
                                </label>
                            @endforeach
                        </div>

                        @error('growth_goals')
                            <small class="text-red-600">{{ $message }}</small>
                        @enderror
                    </div>

                    <label class="field">
                        <span>Monthly Marketing Budget <b>*</b></span>
                        <select wire:model="budget" required>
                            <option value="" disabled>Select your monthly marketing budget</option>
                            @foreach ([
                                'Below R5,000',
                                'R5,000 – R10,000',
                                'R10,000 – R20,000',
                                'R20,000 – R35,000',
                                'R35,000 – R50,000',
                                'R50,000 – R100,000',
                                'Above R100,000',
                                'Not yet determined',
                            ] as $range)
                                <option value="{{ $range }}">{{ $range }}</option>
                            @endforeach
                        </select>
                        @error('budget')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>

                    <label class="field">
                        <span>Current Biggest Growth Challenge</span>
                        <textarea wire:model="challenge" rows="4" placeholder="Tell us what's holding your growth back..."></textarea>
                        @error('challenge')<small class="text-red-600">{{ $message }}</small>@enderror
                    </label>
                </div>
            </div>
        @endif

        <p class="form-legal mt-5">Fields marked * are required. Your information will only be used to respond to your enquiry.</p>

        @if ($feedback)
            <div class="form-feedback mt-6 {{ $feedbackType === 'success' ? 'is-success' : 'is-error' }}" role="status" aria-live="polite">
                <div class="feedback-icon">
                    @if ($feedbackType === 'success')
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5" /></svg>
                    @else
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4" /><path d="M12 17h.01" /><circle cx="12" cy="12" r="10" /></svg>
                    @endif
                </div>
                <div class="feedback-content">
                    <h4>{{ $feedbackType === 'success' ? 'Enquiry received!' : 'Something went wrong' }}</h4>
                    <p>{{ $feedback }}</p>
                </div>
            </div>
        @endif

        <div class="mt-10 flex items-center justify-between gap-4 border-t border-gray-200 pt-6">
            <x-button type="button" wire:click="previous" variant="ghost" class="{{ $step > 1 ? '' : 'invisible' }}">
                ← Back
            </x-button>

            @if ($step < $totalSteps)
                <x-button type="button" wire:click="next" variant="primary">
                    Continue <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>
            @else
                <x-button type="submit" variant="primary" wire:loading.attr="disabled" wire:target="submit">
                    <span wire:loading.remove wire:target="submit">Submit Enquiry</span>
                    <span wire:loading wire:target="submit">Submitting…</span>
                    <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>
            @endif
        </div>
    </form>
</div>
