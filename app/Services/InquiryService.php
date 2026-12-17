<?php

namespace App\Services;

use App\Mail\InquiryReceived;
use App\Mail\OfferEnquiryReceived;
use App\Models\Inquiry;
use App\Models\OfferEnquiry;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryService
{
    public function create(array $attributes): Inquiry
    {
        $inquiry = Inquiry::create($attributes);

        $this->notify($inquiry);

        return $inquiry;
    }

    public function notify(Inquiry $inquiry): void
    {
        $recipient = setting('contact.notify_email');

        if (blank($recipient)) {
            return;
        }

        try {
            Mail::to($recipient)->send(new InquiryReceived($inquiry));
        } catch (Throwable $exception) {
            report($exception);
        }
    }

    public function createOfferEnquiry(array $attributes): OfferEnquiry
    {
        $enquiry = OfferEnquiry::create($attributes);

        $this->notifyOfferEnquiry($enquiry);

        return $enquiry;
    }

    public function notifyOfferEnquiry(OfferEnquiry $enquiry): void
    {
        $recipient = setting('contact.notify_email');

        if (blank($recipient)) {
            return;
        }

        try {
            Mail::to($recipient)->send(new OfferEnquiryReceived($enquiry));
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
