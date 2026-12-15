<?php

namespace App\External\Google;

class GmailEmailHelper
{
    /**
     * Modify emails in the form foo+bar@gmail.com to foo@gmail.com
     * Do not modify emails in the form of foo+bar@test.com.
     *
     * Basically, for gmail based addresses, we can't add a plus based email to a group.
     *
     * googlemail.com is the same mailbox as gmail.com, and Google Groups can report a member
     * under googlemail.com even when they were added as gmail.com, so normalize it first.
     */
    public static function handleGmail($email): string
    {
        $email = preg_replace('#@googlemail\.com$#', '@gmail.com', $email);

        $email = preg_replace("#(.+)\+.*@(gmail.com)#", '$1@$2', $email);

        preg_match('#(.+)@gmail.com#', $email, $matches);

        if (! empty($matches)) {
            $email = str_replace('.', '', $matches[1]).'@gmail.com';
        }

        return $email;
    }
}
