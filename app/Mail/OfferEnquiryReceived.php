<?php

namespace App\Mail;

use App\Models\OfferEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfferEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public OfferEnquiry $enquiry)
    {
        $this->enquiry->loadMissing('offer');
    }

    public function envelope(): Envelope
    {
        $offerTitle = $this->enquiry->offer?->title ?? 'Offer';

        return new Envelope(
            subject: 'New offer enquiry - '.$offerTitle.' - '.$this->enquiry->name(),
            replyTo: $this->enquiry->email ? [$this->enquiry->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.offer-enquiry-received',
            with: [
                'enquiry' => $this->enquiry,
                'offer' => $this->enquiry->offer,
            ],
        );
    }
}
