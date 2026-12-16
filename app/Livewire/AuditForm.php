<?php

namespace App\Livewire;

use App\Services\InquiryService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Component;

class AuditForm extends Component
{
    public int $step = 1;

    public int $totalSteps = 3;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $website = '';

    public string $social_links = '';

    public string $competitors = '';

    public array $growth_goals = [];

    public string $budget = '';

    public string $challenge = '';

    public string $website_check = '';

    public bool $submitted = false;

    public string $feedback = '';

    public string $feedbackType = '';

    public function next(): void
    {
        if ($this->step === 1) {
            $this->validate([
                'first_name' => ['required', 'string', 'max:80'],
                'last_name' => ['required', 'string', 'max:80'],
                'email' => ['required', 'email', 'max:190'],
                'phone' => ['nullable', 'string', 'max:40'],
                'website' => ['required', 'string', 'max:255'],
            ]);
        }

        if ($this->step === 2) {
            $this->validate([
                'social_links' => ['nullable', 'string', 'max:4000'],
                'competitors' => ['nullable', 'string', 'max:4000'],
            ]);
        }

        if ($this->step < $this->totalSteps) {
            $this->step++;
            $this->feedback = '';
        }
    }

    public function previous(): void
    {
        if ($this->step > 1) {
            $this->step--;
            $this->feedback = '';
        }
    }

    public function submit(InquiryService $inquiries): void
    {
        if ($this->website_check !== '') {
            $this->feedbackType = 'success';
            $this->feedback = 'Thank you. Your enquiry has been received.';

            return;
        }

        $this->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'website' => ['required', 'string', 'max:255'],
            'growth_goals' => ['required', 'array', 'min:1'],
            'growth_goals.*' => ['required', 'string', 'max:120'],
            'budget' => ['required', 'string', 'max:120'],
            'social_links' => ['nullable', 'string', 'max:4000'],
            'competitors' => ['nullable', 'string', 'max:4000'],
            'challenge' => ['nullable', 'string', 'max:4000'],
        ]);

        $key = 'inquiry:'.$this->ip();

        if (RateLimiter::tooManyAttempts($key, 6)) {
            $this->feedbackType = 'error';
            $this->feedback = 'You have submitted several enquiries already. Please try again shortly.';

            return;
        }

        RateLimiter::hit($key, 300);

        $inquiries->create([
            'type' => 'audit',
            'status' => 'new',
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'website' => $this->website,
            'data' => [
                'social_links' => $this->social_links,
                'competitors' => $this->competitors,
                'growth_goals' => $this->growth_goals,
                'budget' => $this->budget,
                'challenge' => $this->challenge,
            ],
            'source' => 'growth-audit',
            'page_url' => (string) url()->previous(),
            'ip_hash' => $this->ipHash(),
            'user_agent' => substr((string) request()->userAgent(), 0, 1000),
        ]);

        $this->reset([
            'first_name', 'last_name', 'email', 'phone', 'website',
            'social_links', 'competitors', 'growth_goals', 'budget', 'challenge',
        ]);

        $this->step = 1;
        $this->submitted = true;
        $this->feedbackType = 'success';
        $this->feedback = 'Your enquiry was received. A growth strategist will be in touch within one business day.';

        $this->dispatch('inquiry-submitted', type: 'audit');
    }

    public function render()
    {
        return view('livewire.audit-form');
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
