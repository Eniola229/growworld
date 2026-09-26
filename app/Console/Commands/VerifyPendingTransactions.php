<?php

namespace App\Console\Commands;

use App\Traits\ChecksPendingDeposits;
use Illuminate\Console\Command;

class VerifyPendingTransactions extends Command
{
    use ChecksPendingDeposits;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:verify-pending 
                            {--limit=10 : Maximum number of pending transactions to check}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify pending Korapay wallet transactions and credit or fail them accordingly';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');

        $this->info('Starting pending transaction verification...');

        $this->checkAllPendingDeposits($limit, 'Cron');

        $this->info('Pending transaction verification complete. Check the Logged table for per-transaction results.');

        return 0;
    }
}