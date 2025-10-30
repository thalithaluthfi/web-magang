<?php

namespace App\Jobs;

use App\Models\Magang;
use App\Mail\PendaftaranMagangMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendPendaftaranEmailJob implements ShouldQueue
{
    use Queueable;

    public $magang;

    /**
     * Create a new job instance.
     */
    public function __construct(Magang $magang)
    {
        $this->magang = $magang;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Kirim email konfirmasi ke pendaftar
            Mail::to($this->magang->email)->send(
                new PendaftaranMagangMail($this->magang)
            );
            
            Log::info('Pendaftaran email sent successfully', [
                'magang_id' => $this->magang->id,
                'email' => $this->magang->email
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send pendaftaran email', [
                'magang_id' => $this->magang->id,
                'email' => $this->magang->email,
                'error' => $e->getMessage()
            ]);
            
            // Re-throw exception untuk retry mechanism
            throw $e;
        }
    }
}
