<?php

namespace App\Mail;

use App\Models\Evenement;
use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InscriptionConfirmee extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Utilisateur $utilisateur,
        public Evenement $evenement,
        public Inscription $inscription,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Inscription confirmée — ' . $this->evenement->titre,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.inscription.confirmee',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
