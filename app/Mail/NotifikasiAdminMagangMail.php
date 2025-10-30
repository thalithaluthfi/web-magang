<?php

namespace App\Mail;

use App\Models\Magang;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiAdminMagangMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $magang;

    /**
     * Create a new message instance.
     */
    public function __construct(Magang $magang)
    {
        $this->magang = $magang;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pendaftar Magang Baru',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Gabungkan langsung dengan HTML email
        return new Content(
            htmlString: "
                <h2>Pendaftar Magang Baru</h2>
                <p>Ada pendaftar baru dengan detail berikut:</p>
                <ul>
                    <li>Nama: {$this->magang->nama}</li>
                    <li>Email: {$this->magang->email}</li>
                    <li>Kampus: {$this->magang->kampus}</li>
                    <li>Jurusan: {$this->magang->jurusan}</li>
                </ul>
                <p>Silakan cek panel admin untuk detail lengkap.</p>
            "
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
