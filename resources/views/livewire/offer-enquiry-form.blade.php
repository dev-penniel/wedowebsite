<div class="offer-enquiry-card">
    <div class="journal-sidebar-title">Make an enquiry</div>
    <h2 class="mt-3 font-display text-2xl font-semibold tracking-tight md:text-3xl">Interested in this offer?</h2>
    <p class="mt-2 text-sm leading-7 text-muted">Share your details and our team will get back to you about this promotion.</p>

    <form wire:submit="submit" novalidate class="offer-enquiry-form">
        <input type="hidden" name="offer_id" value="{{ $offerId }}" />

        <div class="offer-enquiry-grid">
            <div class="offer-field">
                <label for="offer-first-name">First name *</label>
                <input id="offer-first-name" type="text" wire:model="first_name" autocomplete="given-name" required maxlength="80" placeholder="Your first name" />
                @error('first_name')<small class="offer-field__error">{{ $message }}</small>@enderror
            </div>
            <div class="offer-field">
                <label for="offer-last-name">Last name *</label>
                <input id="offer-last-name" type="text" wire:model="last_name" autocomplete="family-name" required maxlength="80" placeholder="Your last name" />
                @error('last_name')<small class="offer-field__error">{{ $message }}</small>@enderror
            </div>
            <div class="offer-field">
                <label for="offer-email">Email address *</label>
                <input id="offer-email" type="email" wire:model="email" autocomplete="email" required maxlength="190" placeholder="you@example.com" />
                @error('email')<small class="offer-field__error">{{ $message }}</small>@enderror
            </div>
            <div class="offer-field">
                <label for="offer-phone">Contact number *</label>
                <input id="offer-phone" type="tel" wire:model="phone" autocomplete="tel" required maxlength="40" placeholder="+27 ..." />
                @error('phone')<small class="offer-field__error">{{ $message }}</small>@enderror
            </div>
            <div class="offer-field offer-field--full">
                <label for="offer-message">Your enquiry *</label>
                <textarea id="offer-message" wire:model="message" rows="4" required maxlength="5000" placeholder="Tell us what you would like to know about this offer"></textarea>
                @error('message')<small class="offer-field__error">{{ $message }}</small>@enderror
            </div>
            <div class="hp-field" aria-hidden="true">
                <label for="offer-website-check">Leave this field empty</label>
                <input id="offer-website-check" type="text" wire:model="website_check" tabindex="-1" autocomplete="off" />
            </div>
        </div>

        <x-button type="submit" variant="primary" block class="offer-enquiry-submit" wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">Send enquiry</span>
            <span wire:loading wire:target="submit">Sending...</span>
            <span class="btn__icon" aria-hidden="true">&rarr;</span>
        </x-button>
        <p class="offer-enquiry-privacy">Your details will only be used to respond to this offer enquiry.</p>

        @if ($feedback)
            <div class="offer-feedback {{ $feedbackType }}" role="status" aria-live="polite">
                <i class="fa-solid {{ $feedbackType === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation' }}" aria-hidden="true"></i>
                <div>
                    <strong>{{ $feedbackType === 'success' ? 'Enquiry received!' : 'Unable to send enquiry' }}</strong>
                    <span>{{ $feedback }}</span>
                </div>
            </div>
        @endif
    </form>
</div>
