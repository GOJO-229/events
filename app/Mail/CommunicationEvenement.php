<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommunicationEvenement extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $message;
    public $evenement;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $message, $evenement)
    {
        $this->subject = $subject;
        $this->message = $message;
        $this->evenement = $evenement;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.communication-evenement',
            with: [
                'messageContent' => $this->message,
                'evenement' => $this->evenement,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}