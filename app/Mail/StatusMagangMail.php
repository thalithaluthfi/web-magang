<?php

namespace App\Mail;

use App\Models\Magang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusMagangMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $magang;
    public $status;
    public $pesan;

    /**
     * Create a new message instance.
     */
    public function __construct(Magang $magang, string $status, string $pesan = '')
    {
        $this->magang = $magang;
        $this->status = $status;
        $this->pesan = $pesan;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Update Status Pendaftaran Magang',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.status-magang',
            with: [
                'magang' => $this->magang,
                'status' => $this->status,
                'pesan' => $this->pesan,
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
