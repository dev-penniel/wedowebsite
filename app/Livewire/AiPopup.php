<?php

namespace App\Livewire;

use App\Services\InquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

class AiPopup extends Component
{
    public bool $open = false;

    public string $first_name = '';

    public string $last_name = '';

    public string $business_name = '';

    public string $website = '';

    public string $email = '';

    public string $phone = '';

    public string $website_check = '';

    public bool $success = false;

    public string $message = '';

    public function show(): void
    {
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function submit(InquiryService $inquiries): void
    {
        if ($this->website_check !== '') {
            $this->success = true;
            $this->message = 'Thank you. Our team will be in touch.';

            return;
        }

        $this->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'business_name' => ['required', 'string', 'max:120'],
            'website' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
        ]);

        $key = 'ai-inquiry:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 6)) {
            $this->success = false;
            $this->message = 'You have submitted several enquiries already. Please try again shortly.';

            return;
        }

        RateLimiter::hit($key, 300);

        $inquiries->create([
            'type' => 'ai_verification',
            'status' => 'new',
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->business_name,
            'website' => $this->website ?: null,
            'data' => [
                'business_name' => $this->business_name,
            ],
            'source' => 'chatgpt-popup',
            'page_url' => (string) url()->previous(),
            'ip_hash' => request()->ip() ? hash('sha256', request()->ip().config('app.key')) : null,
            'user_agent' => substr((string) request()->userAgent(), 0, 1000),
        ]);

        $this->reset(['first_name', 'last_name', 'business_name', 'website', 'email', 'phone']);
        $this->success = true;
        $this->message = 'Thank you. Our team will be in touch about ChatGPT verification shortly.';
        $this->open = true;

        $this->dispatch('inquiry-submitted', type: 'ai_verification');
        $this->dispatch('ai-popup-submitted');
    }

    public function render()
    {
        return view('livewire.ai-popup');
    }
}
