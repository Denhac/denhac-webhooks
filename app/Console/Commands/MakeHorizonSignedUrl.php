<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

#[Signature('denhac:make-horizon-signed-url')]
#[Description('Create a signed URL to populate the secret cookie and get access to horizon')]
class MakeHorizonSignedUrl extends Command
{
    public function handle(): void
    {
        $url = URL::temporarySignedRoute('horizon-signed-url', now()->addMinutes(5));
        $this->info($url);
    }
}
