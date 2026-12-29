<?php

namespace App\Support;

/**
 * Strict checks for the website sign-up: a real full name (first and last name) and an email address that can
 * really receive mail (proper format, a domain that exists and accepts mail, no throwaway inbox, no common typo).
 */
class SignupCheck
{
    /** Throwaway / temporary inbox services: accounts made with these are never real customers. */
    private const DISPOSABLE = [
        'mailinator.com', 'guerrillamail.com', 'guerrillamail.net', 'guerrillamail.org', 'sharklasers.com', 'grr.la',
        '10minutemail.com', '10minutemail.net', 'tempmail.com', 'temp-mail.org', 'temp-mail.io', 'tempmail.net',
        'tempmail.plus', 'tempmailo.com', 'tmpmail.org', 'tmpmail.net', 'yopmail.com', 'yopmail.net', 'trashmail.com',
        'trashmail.de', 'getnada.com', 'nada.email', 'dispostable.com', 'maildrop.cc', 'fakeinbox.com',
        'throwawaymail.com', 'mintemail.com', 'emailondeck.com', 'mohmal.com', 'moakt.com', 'burnermail.io',
        'mailnesia.com', 'spamgourmet.com', 'mytemp.email', 'tempinbox.com', 'mailcatch.com', 'inboxkitten.com',
        'emailfake.com', 'fakemail.net', 'getairmail.com', 'discard.email', 'mailpoof.com', 'tempr.email',
        'spambox.us', 'mail.tm', 'mail.gw', 'internxt.com', 'linshiyouxiang.net', 'minuteinbox.com', 'emltmp.com',
        'tempmailaddress.com', 'mvrht.net', 'harakirimail.com', 'spam4.me', 'byom.de', 'trash-mail.com',
    ];

    /** Common misspellings of the big mail providers, with the address the person most likely meant. */
    private const TYPOS = [
        'gmial.com' => 'gmail.com', 'gmai.com' => 'gmail.com', 'gamil.com' => 'gmail.com', 'gmal.com' => 'gmail.com',
        'gmaill.com' => 'gmail.com', 'gmail.co' => 'gmail.com', 'gmail.con' => 'gmail.com', 'gmail.cm' => 'gmail.com',
        'gmail.om' => 'gmail.com', 'gmail.comm' => 'gmail.com', 'gnail.com' => 'gmail.com', 'gmali.com' => 'gmail.com',
        'gmail.ph' => 'gmail.com', 'gmail.com.ph' => 'gmail.com', 'gimail.com' => 'gmail.com', 'gmeil.com' => 'gmail.com',
        'yaho.com' => 'yahoo.com', 'yahooo.com' => 'yahoo.com', 'yahoo.con' => 'yahoo.com', 'yhoo.com' => 'yahoo.com',
        'yahoo.co' => 'yahoo.com', 'hotmial.com' => 'hotmail.com', 'hotmai.com' => 'hotmail.com', 'hotmail.con' => 'hotmail.com',
        'hotmal.com' => 'hotmail.com', 'outlok.com' => 'outlook.com', 'outlook.con' => 'outlook.com', 'outloo.com' => 'outlook.com',
        'iclud.com' => 'icloud.com', 'icloud.con' => 'icloud.com', 'icoud.com' => 'icloud.com',
    ];

    /** Words that are not names. */
    private const FAKE_WORDS = [
        'test', 'tester', 'testing', 'asdf', 'asd', 'qwerty', 'admin', 'user', 'username', 'none', 'null',
        'n/a', 'xxx', 'abc', 'aaa', 'sample', 'guest', 'anonymous', 'unknown', 'name', 'firstname', 'lastname',
        'fullname', 'customer', 'client', 'buyer', 'seller', 'myself', 'dummy', 'fake', 'nobody',
    ];

    /** Tidies the name the way it is saved: single spaces, no spaces around hyphens. */
    public static function cleanName(string $name): string
    {
        $name = preg_replace('/\s+/u', ' ', trim($name));

        return preg_replace('/\s*-\s*/u', '-', $name);
    }

    /** Null when the name looks like a real full name, otherwise the message to show. */
    public static function nameProblem(string $name): ?string
    {
        $ask = 'Please enter your real full name: first name and last name (e.g. Juan Dela Cruz).';
        $len = mb_strlen($name);
        if ($len < 5 || $len > 100) {
            return $ask;
        }
        // Letters (any language, ñ included), spaces, hyphens, apostrophes and periods only: no digits, emails or symbols.
        if (! preg_match("/^[\\p{L}\\p{M}][\\p{L}\\p{M} .'’-]*$/u", $name)) {
            return 'Your name can only have letters, spaces, hyphens (-), apostrophes (\') and periods (.).';
        }
        $words = array_values(array_filter(preg_split('/[\s-]+/u', $name), fn ($w) => preg_match('/\p{L}/u', $w)));
        $real = array_filter($words, fn ($w) => mb_strlen(preg_replace("/[.'’]/u", '', $w)) >= 2);
        if (count($words) < 2 || count($real) < 2) {
            return $ask;
        }
        foreach ($words as $w) {
            $plain = mb_strtolower(preg_replace("/[.'’]/u", '', $w));
            if (in_array($plain, self::FAKE_WORDS, true)) {
                return $ask;
            }
            // The same letter three or more times in a row, or one letter repeated ("aaaa"), is not a name.
            if (preg_match('/(\p{L})\1\1/u', $plain) || (mb_strlen($plain) >= 3 && count(array_unique(mb_str_split($plain))) === 1)) {
                return $ask;
            }
            // A long run of consonants ("sdfghk") is keyboard mashing, not a name.
            if (preg_match('/[bcdfghjklmnpqrstvwxz]{6,}/u', $plain)) {
                return $ask;
            }
        }

        return null;
    }

    /** Null when the email looks like a real, working address, otherwise the message to show. */
    public static function emailProblem(string $email): ?string
    {
        $bad = 'Please enter your real email address, the one you use every day (e.g. juan.delacruz@gmail.com).';
        if ($email === '' || mb_strlen($email) > 254 || ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || ! preg_match('/^[a-z0-9._%+\-]+@[a-z0-9](?:[a-z0-9\-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9\-]*[a-z0-9])?)*\.[a-z]{2,}$/', $email)) {
            return $bad;
        }
        [$local, $domain] = explode('@', $email, 2);
        if (isset(self::TYPOS[$domain])) {
            return 'Did you mean '.$local.'@'.self::TYPOS[$domain].'? Please check the spelling of your email.';
        }
        foreach (self::DISPOSABLE as $d) {
            if ($domain === $d || str_ends_with($domain, '.'.$d)) {
                return 'Temporary or throwaway email addresses are not accepted. Please use your real email address.';
            }
        }
        if (in_array(mb_strtolower($local), ['test', 'tester', 'asdf', 'qwerty', 'abc', 'admin', 'noreply', 'no-reply', 'example', 'sample', 'fake', 'dummy'], true)
            || in_array($domain, ['example.com', 'example.org', 'example.net', 'test.com', 'email.com', 'domain.com', 'mail.com.ph'], true)) {
            return $bad;
        }
        // The domain must exist and accept mail (MX record, or at least an address record).
        if (! self::domainAcceptsMail($domain)) {
            return 'We could not find the email provider "'.$domain.'". Please check your email address.';
        }

        return null;
    }

    private static function domainAcceptsMail(string $domain): bool
    {
        if (in_array($domain, ['gmail.com', 'yahoo.com', 'yahoo.com.ph', 'outlook.com', 'hotmail.com', 'icloud.com', 'live.com', 'ymail.com', 'protonmail.com', 'proton.me'], true)) {
            return true;   // the big providers: no lookup needed
        }
        try {
            if (function_exists('checkdnsrr')) {
                if (checkdnsrr($domain.'.', 'MX') || checkdnsrr($domain.'.', 'A') || checkdnsrr($domain.'.', 'AAAA')) {
                    return true;
                }

                // Only trust a "not found" when the lookup itself works: if even gmail.com can't be found, DNS is down.
                return ! checkdnsrr('gmail.com.', 'MX');
            }
        } catch (\Throwable) {
            return true;   // never block sign-ups because the DNS lookup itself failed
        }

        return true;
    }
}
