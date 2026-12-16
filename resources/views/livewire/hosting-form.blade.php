<div class="hosting-form-card">
    <h2>{{ setting('hosting.form_heading') }}</h2>
    <p class="intro">{{ setting('hosting.form_intro') }}</p>

    <form wire:submit="submit" novalidate>
        <div class="hosting-fields">
            <div class="hosting-field">
                <label for="hosting-first-name">First name *</label>
                <input id="hosting-first-name" type="text" wire:model="first_name" autocomplete="given-name" required maxlength="80" placeholder="Your first name" />
                @error('first_name')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hosting-field">
                <label for="hosting-last-name">Last name *</label>
                <input id="hosting-last-name" type="text" wire:model="last_name" autocomplete="family-name" required maxlength="80" placeholder="Your last name" />
                @error('last_name')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hosting-field full">
                <label for="hosting-business">Business name <span class="font-normal text-muted">(optional)</span></label>
                <input id="hosting-business" type="text" wire:model="business_name" autocomplete="organization" maxlength="120" placeholder="Your business or organisation" />
                @error('business_name')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hosting-field full">
                <label for="hosting-email">Email address *</label>
                <input id="hosting-email" type="email" wire:model="email" autocomplete="email" required maxlength="190" placeholder="you@example.com" />
                @error('email')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hosting-field">
                <label for="hosting-phone">Contact number *</label>
                <input id="hosting-phone" type="tel" wire:model="phone" autocomplete="tel" required maxlength="40" placeholder="+27 ..." />
                @error('phone')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hosting-field">
                <label for="hosting-website">Website <span class="font-normal text-muted">(optional)</span></label>
                <input id="hosting-website" type="url" wire:model="website" maxlength="255" placeholder="https://yourwebsite.com" />
                @error('website')<small class="text-red-600">{{ $message }}</small>@enderror
            </div>
            <div class="hp-field" aria-hidden="true">
                <label for="hosting-website-check">Leave this field empty</label>
                <input id="hosting-website-check" type="text" wire:model="website_check" tabindex="-1" autocomplete="off" />
            </div>
        </div>

        <x-button type="submit" variant="primary" block class="hosting-submit" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">{{ setting('hosting.form_cta') }}</span>
            <span wire:loading wire:target="submit">Submitting…</span>
            <span class="btn__icon" aria-hidden="true">↗</span>
        </x-button>
        <p class="hosting-privacy">{{ setting('hosting.privacy') }}</p>

        @if ($feedback)
            <div class="hosting-feedback {{ $feedbackType }}" role="status" aria-live="polite">
                <i class="fa-solid {{ $feedbackType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                <div>
                    <strong>{{ $feedbackType === 'success' ? 'Enquiry received!' : 'Unable to submit enquiry' }}</strong>
                    <span>{{ $feedback }}</span>
                </div>
            </div>
        @endif
    </form>
</div>
