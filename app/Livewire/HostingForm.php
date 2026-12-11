<?php

namespace App\Livewire;

use App\Services\InquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class HostingForm extends Component
{
    public string $first_name = '';

    public string $last_name = '';

    public string $business_name = '';

    public string $email = '';

    public string $phone = '';

    public string $website = '';

    public string $website_check = '';

    public bool $submitted = false;

    public string $feedback = '';

    public string $feedbackType = '';

    public function submit(InquiryService $inquiries): void
    {
        if ($this->website_check !== '') {
            $this->feedbackType = 'success';
            $this->feedback = 'Thank you. Your hosting enquiry has been received.';

            return;
        }

        $this->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'business_name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'website' => ['nullable', 'string', 'max:255'],
        ]);

        $key = 'hosting-inquiry:'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, 6)) {
            $this->feedbackType = 'error';
            $this->feedback = 'You have submitted several enquiries already. Please try again shortly.';

            return;
        }

        RateLimiter::hit($key, 300);

        $inquiries->create([
            'type' => 'hosting',
            'status' => 'new',
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->business_name ?: null,
            'website' => $this->website ?: null,
            'data' => [
                'business_name' => $this->business_name,
            ],
            'source' => 'hosting-interest',
            'page_url' => (string) url()->previous(),
            'ip_hash' => $this->ipHash(),
            'user_agent' => substr((string) request()->userAgent(), 0, 1000),
        ]);

        $this->reset(['first_name', 'last_name', 'business_name', 'email', 'phone', 'website']);
        $this->submitted = true;
        $this->feedbackType = 'success';
        $this->feedback = 'Thank you. Our team will be in touch as soon as hosting is ready.';

        $this->dispatch('inquiry-submitted', type: 'hosting');
    }

    public function render()
    {
        return view('livewire.hosting-form');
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
