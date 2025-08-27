<?php

namespace App\Mail;

use App\Models\Voter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VoterRegistrationMail extends Mailable
{
   use Queueable, SerializesModels;

    public $voter;

    public function __construct(Voter $voter)
    {
        $this->voter = $voter;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Voter Registration Confirmation - Registration ID: ' . $this->voter->register_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.voter-registration',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
