<?php

namespace App\Console\Commands\QuickBooks;

use App\External\QuickBooks\QuickBooksAuthSettings;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use QuickBooksOnline\API\Core\OAuth\OAuth2\OAuth2LoginHelper;

#[Signature('quickbooks:link')]
#[Description('Generate link to auth denhac QuickBooks instance')]
class Link extends Command
{
    public function handle(): void
    {
        if (QuickBooksAuthSettings::hasKnownAuth()) {
            $shouldContinue = $this->confirm('We have an existing access token, are you sure you want to generate a new one?');
            if (! $shouldContinue) {
                return;
            }

            QuickBooksAuthSettings::forgetDataServiceInfo();
        }

        /** @var OAuth2LoginHelper $OAuth2LoginHelper */
        $OAuth2LoginHelper = app(OAuth2LoginHelper::class);

        $authUrl = $OAuth2LoginHelper->getAuthorizationCodeURL();

        $this->info($authUrl);
    }
}
