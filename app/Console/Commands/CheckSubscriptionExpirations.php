<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SellerSubscription;
use Carbon\Carbon;

class CheckSubscriptionExpirations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired subscriptions and update status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired subscriptions...');

        $expiredSubscriptions = SellerSubscription::where('status', 'active')
            ->where('end_date', '<', Carbon::now())
            ->get();

        $count = 0;
        foreach ($expiredSubscriptions as $subscription) {
            // Logic for auto-renewal could go here
            // For now, strictly expire them
            $subscription->update(['status' => 'expired']);
            $count++;
        }

        $this->info("Expired {$count} subscriptions.");
    }
}
