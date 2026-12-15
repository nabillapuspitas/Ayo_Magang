<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PemberitahuanPeserta extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array{path?: string, name?: string}|null  $lampiran
     */
    public function __construct(
        public User $user,
        public string $judul,
        public string $pesan,
        public ?array $lampiran = null
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->judul . ' - Magang Diskominfo Grobogan',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pemberitahuan',
        );
    }

    public function attachments(): array
    {
        if (empty($this->lampiran['path'])) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $this->lampiran['path'])
                ->as($this->lampiran['name'] ?? basename($this->lampiran['path']))
                ->withMime('application/pdf'),
        ];
    }
}
