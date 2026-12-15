<?php

namespace Tests\Unit\External\Google;

use App\External\Google\GmailEmailHelper;
use Tests\TestCase;

class GmailEmailHelperTest extends TestCase
{
    /** @test */
    public function gmail_dots_and_plus_are_removed(): void
    {
        $this->assertEquals('fooBar@gmail.com', GmailEmailHelper::handleGmail('foo.Bar+baz@gmail.com'));
    }

    /** @test */
    public function googlemail_is_normalized_to_gmail(): void
    {
        $this->assertEquals('dustyakom@gmail.com', GmailEmailHelper::handleGmail('dusty.akom@googlemail.com'));
        $this->assertEquals('dustyakom@gmail.com', GmailEmailHelper::handleGmail('dusty.akom+test@googlemail.com'));
    }

    /** @test */
    public function non_gmail_addresses_are_unchanged(): void
    {
        $this->assertEquals('foo.bar+baz@test.com', GmailEmailHelper::handleGmail('foo.bar+baz@test.com'));
        $this->assertEquals('foo.bar@notgooglemail.com.example', GmailEmailHelper::handleGmail('foo.bar@notgooglemail.com.example'));
    }
}
