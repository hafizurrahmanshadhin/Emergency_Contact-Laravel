<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ProcessQueueCommand extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process queued jobs, Sending emergency notifications to users.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int {
        Artisan::call('queue:work', ['--stop-when-empty' => true]);

        $this->info('Queue processed successfully.');

        return 0;
    }
}
