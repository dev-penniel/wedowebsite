<?php

use App\Livewire\AiPopup;
use App\Livewire\AuditForm;
use App\Livewire\HostingForm;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function () {
    Mail::fake();
});

test('the audit form walks through three steps and stores an enquiry', function () {
    Livewire::test(AuditForm::class)
        ->set('first_name', 'Naledi')
        ->set('last_name', 'Mokoena')
        ->set('email', 'naledi@example.com')
        ->set('website', 'example.com')
        ->call('next')
        ->assertSet('step', 2)
        ->set('competitors', 'competitor.com')
        ->call('next')
        ->assertSet('step', 3)
        ->set('growth_goals', [
            '01. AI Search & ChatGPT Business Profile',
            '06. Custom Software & Business Automation',
        ])
        ->set('budget', 'R25k - R50k')
        ->set('challenge', 'Our traffic does not convert.')
        ->call('submit')
        ->assertSet('submitted', true)
        ->assertSet('growth_goals', [])
        ->assertHasNoErrors();

    $inquiry = Inquiry::sole();

    expect($inquiry->type)->toBe(Inquiry::TYPE_AUDIT)
        ->and($inquiry->email)->toBe('naledi@example.com')
        ->and($inquiry->data['growth_goals'])->toBe([
            '01. AI Search & ChatGPT Business Profile',
            '06. Custom Software & Business Automation',
        ])
        ->and($inquiry->ip_hash)->not->toBeNull();
});

test('the audit form renders each service as a multiple-choice checkbox', function () {
    Livewire::test(AuditForm::class)
        ->set('first_name', 'Naledi')
        ->set('last_name', 'Mokoena')
        ->set('email', 'naledi@example.com')
        ->set('website', 'example.com')
        ->call('next')
        ->call('next')
        ->assertSet('step', 3)
        ->assertSee('Select every service you need')
        ->assertSeeHtml('type="checkbox"')
        ->assertSeeHtml('wire:model="growth_goals"')
        ->assertSee('Live Dashboards, Integration');
});

test('the audit form rejects missing required fields', function () {
    Livewire::test(AuditForm::class)
        ->call('next')
        ->assertHasErrors(['first_name', 'last_name', 'email', 'website'])
        ->set('first_name', 'Naledi')
        ->set('last_name', 'Mokoena')
        ->set('email', 'not-an-email')
        ->set('website', 'example.com')
        ->call('next')
        ->assertHasErrors(['email']);
});

test('the honeypot silently swallows bot submissions', function () {
    Livewire::test(AuditForm::class)
        ->set('website_check', 'http://spam.example')
        ->call('submit')
        ->assertSet('feedbackType', 'success');

    expect(Inquiry::count())->toBe(0);
});

test('the hosting form stores a hosting enquiry', function () {
    Livewire::test(HostingForm::class)
        ->set('first_name', 'Thabo')
        ->set('last_name', 'Dlamini')
        ->set('business_name', 'Dlamini Studio')
        ->set('email', 'thabo@example.com')
        ->set('phone', '0821234567')
        ->call('submit')
        ->assertSet('submitted', true)
        ->assertHasNoErrors();

    $inquiry = Inquiry::sole();

    expect($inquiry->type)->toBe(Inquiry::TYPE_HOSTING)
        ->and($inquiry->company)->toBe('Dlamini Studio')
        ->and($inquiry->source)->toBe('hosting-interest');
});

test('the ai popup opens, validates and stores an enquiry', function () {
    Livewire::test(AiPopup::class)
        ->assertSet('open', false)
        ->call('show')
        ->assertSet('open', true)
        ->set('first_name', 'Lerato')
        ->set('last_name', 'Nkosi')
        ->set('business_name', 'Nkosi & Co')
        ->set('email', 'lerato@example.com')
        ->set('phone', '0837654321')
        ->call('submit')
        ->assertSet('success', true)
        ->assertHasNoErrors();

    expect(Inquiry::sole()->type)->toBe(Inquiry::TYPE_AI);
});
