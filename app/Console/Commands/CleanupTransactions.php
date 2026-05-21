<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use Illuminate\Console\Command;

class CleanupTransactions extends Command
{
    protected $signature = 'app:cleanup-transactions';

    protected $description = 'Mark old pending transactions as expired';

    public function handle(): int
    {
        $count = Transaction::query()
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subDay())
            ->update(['status' => 'expired']);
        $this->info("Marked {$count} transactions as expired.");
        return self::SUCCESS;
    }
}
