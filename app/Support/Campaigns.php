<?php

namespace App\Support;

use App\Mail\CampaignMail;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

/**
 * Newsletters to the subscribers, sent one email per person (with their own unsubscribe link) from the same
 * mailer as the welcome email. Each newsletter lives in resources/newsletters/<slug>/: meta.json (subject, title),
 * email.html (the body; "cid:poster" is the poster picture, {{unsubscribe}} the person's unsubscribe link) and poster.jpg.
 * newsletter_sends remembers who got which newsletter, so nobody gets one twice and sending can continue later.
 */
final class Campaigns
{
    private const KEY = 'newsletter-sends-table-v1';

    public static function ensureTable(): void
    {
        if (Cache::get(self::KEY)) {
            return;
        }
        if (! Schema::hasTable('newsletter_sends')) {
            Schema::create('newsletter_sends', function (Blueprint $t) {
                $t->id();
                $t->string('campaign', 80);
                $t->string('email', 190);
                $t->timestamp('sent_at')->nullable();
                $t->unique(['campaign', 'email']);
            });
        }
        Cache::forever(self::KEY, true);
    }

    public static function dir(string $slug = ''): string
    {
        return resource_path('newsletters'.($slug !== '' ? '/'.$slug : ''));
    }

    /** @return array<string, array{subject: string, title: string}> newest first */
    public static function all(): array
    {
        $out = [];
        foreach (glob(self::dir().'/*/meta.json') ?: [] as $f) {
            $meta = json_decode((string) file_get_contents($f), true) ?: [];
            $out[basename(dirname($f))] = ['subject' => (string) ($meta['subject'] ?? ''), 'title' => (string) ($meta['title'] ?? basename(dirname($f))), 'order' => (string) ($meta['date'] ?? ''),
                // "audience": "course" sends to every online course student instead of the newsletter subscribers.
                'audience' => (string) ($meta['audience'] ?? 'subscribers')];
        }
        uasort($out, fn ($a, $b) => strcmp($b['order'], $a['order']));

        return $out;
    }

    public static function get(string $slug): ?array
    {
        return preg_match('/^[a-z0-9-]{3,80}$/', $slug) ? (self::all()[$slug] ?? null) : null;
    }

    public static function sentCount(string $slug): int
    {
        self::ensureTable();

        return DB::table('newsletter_sends')->where('campaign', $slug)->whereNotNull('sent_at')->count();
    }

    private static function waiting(string $slug)
    {
        self::ensureTable();

        $sent = DB::table('newsletter_sends')->where('campaign', $slug)->select('email');
        if ((self::get($slug)['audience'] ?? '') === 'course') {
            // Every online course student, except those who unsubscribed from our newsletters.
            $ids = CourseResults::studentIds() ?: [0];
            $students = DB::table('members as m')
                ->leftJoin('newsletter_subscribers as s', 's.email', '=', 'm.email')
                ->whereIn('m.id', $ids)->whereNull('s.unsubscribed_at')
                ->select('m.id as id', 'm.email as email', 's.token as token');

            return DB::query()->fromSub($students, 'w')->whereNotIn('email', $sent);
        }

        return DB::table('newsletter_subscribers')->whereNull('unsubscribed_at')
            ->whereNotIn('email', $sent);
    }

    public static function waitingCount(string $slug): int
    {
        return Newsletter::hasTables() ? self::waiting($slug)->count() : 0;
    }

    /** Sends the next batch. @return array{sent: int, error: ?string} */
    public static function sendBatch(string $slug, int $max = 15): array
    {
        if (! self::get($slug) || ! Newsletter::hasTables()) {
            return ['sent' => 0, 'error' => 'Newsletter not found.'];
        }
        @set_time_limit(150);
        $sent = 0;
        $error = null;
        foreach (self::waiting($slug)->orderBy('id')->limit($max)->get(['email', 'token']) as $row) {
            if (! filter_var($row->email, FILTER_VALIDATE_EMAIL)) {
                DB::table('newsletter_sends')->insertOrIgnore(['campaign' => $slug, 'email' => $row->email, 'sent_at' => null]);   // skipped: not an email address
                continue;
            }
            if (! DB::table('newsletter_sends')->insertOrIgnore(['campaign' => $slug, 'email' => $row->email, 'sent_at' => null])) {
                continue;   // someone else is sending to this person right now
            }
            try {
                self::mailer()->to($row->email)->send(new CampaignMail($slug, $row->token ? Newsletter::unsubscribeUrl($row->token) : Site::url('/account')));
                DB::table('newsletter_sends')->where(['campaign' => $slug, 'email' => $row->email])->update(['sent_at' => now()]);
                $sent++;
            } catch (\Throwable $e) {
                DB::table('newsletter_sends')->where(['campaign' => $slug, 'email' => $row->email])->delete();   // try again later
                $error = class_basename($e).': '.mb_substr(preg_replace('/\s+/', ' ', $e->getMessage()), 0, 300);
                Log::error('[newsletter] '.$slug.' failed', ['error' => $error]);
                break;   // a refused login or a daily sending limit: stop and try again later
            }
        }

        return ['sent' => $sent, 'error' => $error];
    }

    /** One copy to a staff address, to check it before sending. */
    public static function sendTest(string $slug, string $to): ?string
    {
        try {
            self::mailer()->to($to)->send(new CampaignMail($slug, Site::url('/account')));

            return null;
        } catch (\Throwable $e) {
            return class_basename($e).': '.mb_substr(preg_replace('/\s+/', ' ', $e->getMessage()), 0, 300);
        }
    }

    /** Newsletters go out from the website mailbox (info@jflsolar.ph) instead of Gmail, when the owner switched it on. Gmail stays saved for the welcome email. */
    public static function viaMailbox(): bool
    {
        return is_file(storage_path('app/newsletters-via-mailbox')) && Inquiries::mailReady();
    }

    public static function setViaMailbox(bool $on): void
    {
        $f = storage_path('app/newsletters-via-mailbox');
        if ($on) {
            @mkdir(dirname($f), 0755, true);
            file_put_contents($f, now()->toIso8601String());
        } else {
            @unlink($f);
        }
    }

    /** The address subscribers see the newsletter from. */
    public static function fromAddress(): ?string
    {
        return self::viaMailbox() ? (config('mail.from.address') ?: null) : WelcomeEmail::fromAddress();
    }

    private static function mailer()
    {
        return Mail::mailer(! self::viaMailbox() && WelcomeEmail::viaGmail() ? 'gmail' : null);
    }
}
