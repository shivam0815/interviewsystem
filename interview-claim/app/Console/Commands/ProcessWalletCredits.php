<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WalletTransaction;

class WalletProcess extends Command
{
    protected $signature = 'wallet:process';
    protected $description = 'Approve scheduled wallet credits when due';

    public function handle(): int
    {
        $txns = WalletTransaction::where('status', 'pending')
            ->whereNotNull('available_at')
            ->where('available_at', '<=', now())
            ->get();

        foreach ($txns as $t) {
            $t->update([
                'status' => 'approved',
                'processed_at' => now(),
            ]);
        }

        $this->info('Processed: '.$txns->count());
        return self::SUCCESS;
    }
}


