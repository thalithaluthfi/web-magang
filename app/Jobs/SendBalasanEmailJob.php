<?php

namespace App\Jobs;

use App\Models\Magang;
use App\Mail\BalasanMagangMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendBalasanEmailJob implements ShouldQueue
{
    use Queueable;

    public $magang;
    public $status;
    public $pesan;
    public $adminName;

    /**
     * Create a new job instance.
     */
    public function __construct(Magang $magang, string $status, string $pesan = '', string $adminName = 'Admin')
    {
        $this->magang = $magang;
        $this->status = $status;
        $this->pesan = $pesan;
        $this->adminName = $adminName;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Kirim email balasan ke pendaftar
            Mail::to($this->magang->email)->send(
                new BalasanMagangMail($this->magang, $this->status, $this->pesan, $this->adminName)
            );
            
            Log::info('Balasan email sent successfully', [
                'magang_id' => $this->magang->id,
                'email' => $this->magang->email,
                'status' => $this->status,
                'admin' => $this->adminName
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send balasan email', [
                'magang_id' => $this->magang->id,
                'email' => $this->magang->email,
                'status' => $this->status,
                'admin' => $this->adminName,
                'error' => $e->getMessage()
            ]);
            
            // Re-throw exception untuk retry mechanism
            throw $e;
        }
    }
}
