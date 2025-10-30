<?php

namespace App\Jobs;

use App\Models\Magang;
use App\Mail\NotifikasiAdminMagangMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendNotifikasiAdminEmailJob implements ShouldQueue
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
            // Kirim email notifikasi ke admin
            Mail::to(config('mail.from.address'))->send(
                new NotifikasiAdminMagangMail($this->magang)
            );
            
            Log::info('Admin notification email sent successfully', [
                'magang_id' => $this->magang->id,
                'admin_email' => config('mail.from.address')
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification email', [
                'magang_id' => $this->magang->id,
                'admin_email' => config('mail.from.address'),
                'error' => $e->getMessage()
            ]);
            
            // Re-throw exception untuk retry mechanism
            throw $e;
        }
    }
}
