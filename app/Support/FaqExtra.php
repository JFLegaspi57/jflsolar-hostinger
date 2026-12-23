<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Extra FAQ questions added by staff from members' questions (Admin → Inquiries → "Add to FAQ"). Stored in app_secrets. */
final class FaqExtra
{
    private const KEY = 'faq_extra';

    /** @return list<array{q: string, a: string}> */
    public static function all(): array
    {
        try {
            InboundMail::ensureTable();
            $r = json_decode((string) DB::table('app_secrets')->where('key', self::KEY)->value('value'), true);
        } catch (\Throwable) {
            return [];
        }

        return is_array($r) ? array_values(array_filter($r, fn ($x) => is_array($x) && ($x['q'] ?? '') !== '' && ($x['a'] ?? '') !== '')) : [];
    }

    public static function add(string $q, string $a): void
    {
        $all = self::all();
        $all[] = ['q' => $q, 'a' => $a];
        self::save($all);
    }

    public static function remove(int $index): void
    {
        $all = self::all();
        unset($all[$index]);
        self::save(array_values($all));
    }

    private static function save(array $all): void
    {
        InboundMail::ensureTable();
        DB::table('app_secrets')->updateOrInsert(['key' => self::KEY], ['value' => json_encode($all, JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]);
    }
}
