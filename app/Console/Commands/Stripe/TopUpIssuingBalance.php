<?php

namespace App\Console\Commands\Stripe;

use App\Actions\Stripe\SetIssuingBalanceToValue;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('stripe:top-up-issuing-balance')]
#[Description('Tops up the stripe issuing balance to $1,000')]
class TopUpIssuingBalance extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        // This code should only be temporary until we have the full system built out to manage current issuing balance

        $today = Carbon::today();
        app(SetIssuingBalanceToValue::class)
            ->onQueue()
            ->execute(100000, "Top-Up to $1,000 on {$today->toFormattedDayDateString()}");
    }
}
