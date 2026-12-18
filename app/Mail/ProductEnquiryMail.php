<?php

namespace App\Mail;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ProductEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public Enquiry $enquiry;

    public function __construct(Enquiry $enquiry)
    {
        $this->enquiry = $enquiry;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: config('constants.EMAIL.from'),
            subject: 'New Product Enquiry'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.product-enquiry'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}