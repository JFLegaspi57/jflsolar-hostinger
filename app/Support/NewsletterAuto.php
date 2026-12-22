<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Automatic newsletter sending: a newsletter switched to "automatic" in Admin → Subscribers goes out by itself,
 * a few emails at a time, until every subscriber has it. There is no cron job on the hosting, so the website does
 * it in the background after ordinary page visits (see the SendNewsletters middleware): at most one small batch
 * every 10 minutes, and never more than the daily allowance, so the mailbox keeps room for everyday emails.
 * A refused send (for example the mail server's daily limit) pauses it for an hour; nobody gets a newsletter twice.
 */
final class NewsletterAuto
{
    public const BATCH = 5;

    public const EVERY_MINUTES = 10;

    /** Newsletters per rolling 24 hours: Gmail allows about 500 a day; info@jflsolar.ph is on Hostinger Standard Business Email (3,000 a day), so leave room for replies. */
    public static function dailyLimit(): int
    {
        return ! Campaigns::viaMailbox() && WelcomeEmail::viaGmail() ? 450 : 2500;
    }

    public static function on(string $slug): bool
    {
        return Campaigns::get($slug) !== null && is_file(self::file($slug));
    }

    public static function set(string $slug, bool $on): void
    {
        if ($on) {
            @mkdir(dirname(self::file($slug)), 0755, true);
            file_put_contents(self::file($slug), now()->toIso8601String());
        } else {
            @unlink(self::file($slug));
        }
    }

    private static function file(string $slug): string
    {
        return storage_path('app/newsletter-auto/'.preg_replace('/[^a-z0-9-]/', '', $slug));
    }

    /** Newsletters sent in the last 24 hours (all newsletters together). */
    public static function sentLastDay(): int
    {
        if (! Newsletter::hasTables()) {
            return 0;
        }
        Campaigns::ensureTable();

        return DB::table('newsletter_sends')->where('sent_at', '>=', now()->subDay())->count();
    }

    /** @return array{at: ?string, error: ?string, paused: bool} */
    public static function status(): array
    {
        return [
            'at' => Cache::get('newsletter-auto-last-at'),
            'error' => Cache::get('newsletter-auto-last-error'),
            'paused' => Cache::has('newsletter-auto-pause'),
        ];
    }

    /** Sends the next small batch if a newsletter is on automatic, the pause is over and today's allowance has room. */
    public static function tick(): void
    {
        if (! Newsletter::hasTables()) {
            return;
        }
        $slugs = array_values(array_filter(array_keys(Campaigns::all()), fn ($s) => self::on($s)));
        if ($slugs === [] || Cache::has('newsletter-auto-pause')) {
            return;
        }
        if (! Cache::add('newsletter-auto-lock', 1, now()->addMinutes(self::EVERY_MINUTES))) {
            return;   // a batch went out less than 10 minutes ago (or is going out now)
        }
        $room = self::dailyLimit() - self::sentLastDay();
        if ($room <= 0) {
            return;
        }
        foreach (array_reverse($slugs) as $slug) {   // oldest newsletter first
            if (Campaigns::waitingCount($slug) === 0) {
                continue;
            }
            $r = Campaigns::sendBatch($slug, min(self::BATCH, $room));
            Cache::put('newsletter-auto-last-at', now()->toIso8601String(), now()->addDays(30));
            if ($r['error']) {
                Cache::put('newsletter-auto-pause', 1, now()->addHour());
                Cache::put('newsletter-auto-last-error', $r['error'], now()->addDays(2));
                Log::warning('[newsletter-auto] paused for an hour', ['campaign' => $slug, 'error' => $r['error']]);
            } elseif ($r['sent'] > 0) {
                Cache::forget('newsletter-auto-last-error');
            }

            return;
        }
    }
}
