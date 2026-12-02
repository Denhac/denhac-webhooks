<?php

namespace App\Console\Commands\QuickBooks;

use App\Actions\QuickBooks\GenerateVendingNetJournalEntry;
use App\External\QuickBooks\QuickBooksAuthSettings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

#[Signature('quickbooks:generate-vending-net-journal-entry')]
#[Description('Generates a vending net journal entry for yesterday')]
class GenerateVendingNetJournalEntryCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        if (! QuickBooksAuthSettings::hasKnownAuth()) {
            return;
        }
        $yesterday = Carbon::now('America/Denver')->subDay();
        app(GenerateVendingNetJournalEntry::class)
            ->onQueue()
            ->execute($yesterday);
    }
}
