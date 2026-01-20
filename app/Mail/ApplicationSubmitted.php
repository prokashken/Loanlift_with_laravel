<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Attachment;

class ApplicationSubmitted extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $application_data;
    
    public function __construct( $application_data)
    {
        $this->application_data = $application_data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Application Submitted'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application_submitted',
            with: ['application_data' => $this->application_data],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
