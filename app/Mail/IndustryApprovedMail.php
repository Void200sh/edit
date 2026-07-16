<?php

namespace App\Mail;

use App\Models\Industri;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IndustryApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Industri $industri;
    public string $activationUrl;

    public function __construct(User $user, Industri $industri, string $activationUrl)
    {
        $this->user = $user;
        $this->industri = $industri;
        $this->activationUrl = $activationUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftaran Disetujui - ' . config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.industry-approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
