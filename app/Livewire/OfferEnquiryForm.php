<?php

namespace App\Livewire;

use App\Models\Offer;
use App\Models\OfferEnquiry;
use App\Services\InquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Component;

class OfferEnquiryForm extends Component
{
    #[Locked]
    public int $offerId;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $message = '';

    public string $website_check = '';

    public bool $submitted = false;

    public string $feedback = '';

    public string $feedbackType = '';

    public function mount(Offer $offer): void
    {
        $this->offerId = $offer->id;
    }

    public function submit(InquiryService $inquiries): void
    {
        if ($this->website_check !== '') {
            $this->submitted = true;
            $this->feedbackType = 'success';
            $this->feedback = 'Thank you. Our team will be in touch about this offer.';

            return;
        }

        $this->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $offer = Offer::query()->find($this->offerId);

        if (! $offer || ! $offer->isLive()) {
            $this->feedbackType = 'error';
            $this->feedback = 'This offer is no longer available. Please browse our current offers.';

            return;
        }

        $key = 'offer-enquiry:'.$offer->id.':'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->feedbackType = 'error';
            $this->feedback = 'You have already sent several enquiries for this offer. Please try again shortly.';

            return;
        }

        RateLimiter::hit($key, 600);

        $inquiries->createOfferEnquiry([
            'offer_id' => $offer->id,
            'status' => OfferEnquiry::STATUS_NEW,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'message' => $this->message,
            'source' => 'offer-enquiry',
            'page_url' => $offer->url(),
            'ip_hash' => $this->ipHash(),
            'user_agent' => substr((string) request()->userAgent(), 0, 1000),
        ]);

        $this->reset(['first_name', 'last_name', 'email', 'phone', 'message']);
        $this->submitted = true;
        $this->feedbackType = 'success';
        $this->feedback = 'Thank you. Our team will be in touch about this offer soon.';

        $this->dispatch('offer-enquiry-submitted', offerId: $offer->id);
    }

    public function render()
    {
        return view('livewire.offer-enquiry-form');
    }

    protected function ip(): string
    {
        return (string) request()->ip();
    }

    protected function ipHash(): ?string
    {
        $ip = request()->ip();

        return $ip ? hash('sha256', $ip.config('app.key')) : null;
    }
}
