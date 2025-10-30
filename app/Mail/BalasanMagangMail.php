<?php

namespace App\Mail;

 use App\Models\Magang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BalasanMagangMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $magang;
    public $status;
    public $pesan;
    public $adminName;

    /**
     * Create a new message instance.
     */
    public function __construct(Magang $magang, string $status, string $pesan = '', string $adminName = 'Admin')
    {
        $this->magang = $magang;
        $this->status = $status;
        $this->pesan = $pesan;
        $this->adminName = $adminName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->status) {
            'diterima' => 'Selamat! Pendaftaran Magang Anda Diterima',
            'ditolak' => 'Update Status Pendaftaran Magang',
            default => 'Update Status Pendaftaran Magang'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.balasan-magang',
            with: [
                'magang' => $this->magang,
                'status' => $this->status,
                'pesan' => $this->pesan,
                'adminName' => $this->adminName,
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