<?php

namespace App\Console\Commands;

use App\Models\Customer;
use Illuminate\Support\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Jobs\SendSubscriptionExpiredJob;

class SubscriptionExpiryNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscription:expiry-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check which subscribed user has been expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $expired_customers = Customer::where('subscription_end_date', '<=', now()->toDateString())->get();

        foreach ($expired_customers as $customer) {
            Log::info("Found expired subscription for " . $customer->name);
            $expired_date = Carbon::createFromFormat('Y-m-d', $customer->subscription_end_date);
            dispatch(new SendSubscriptionExpiredJob(customer: $customer, expired_date: $expired_date))->onQueue('emails');
        }
    }
}
