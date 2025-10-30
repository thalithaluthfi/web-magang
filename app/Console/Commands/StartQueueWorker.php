<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class StartQueueWorker extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:start-worker {--timeout=60} {--memory=128}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start queue worker untuk memproses email jobs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting queue worker...');
        $this->info('📧 Email jobs akan diproses secara otomatis');
        $this->info('⏹️  Tekan Ctrl+C untuk menghentikan worker');
        
        $timeout = $this->option('timeout');
        $memory = $this->option('memory');
        
        $this->info("⚙️  Timeout: {$timeout}s, Memory: {$memory}MB");
        $this->newLine();
        
        // Jalankan queue worker
        $this->call('queue:work', [
            '--timeout' => $timeout,
            '--memory' => $memory,
            '--tries' => 3,
            '--sleep' => 3,
        ]);
    }
}
