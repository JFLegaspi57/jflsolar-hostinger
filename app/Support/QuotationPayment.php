<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Bank and GCash details printed in the footer of the downloadable package quotations.
 * Kept in the database (app_secrets), never in the code: the repository is public.
 * Entered by staff on Admin -> Contact & settings.
 */
class QuotationPayment
{
    public const FIELDS = [
        'quote_bank_name' => 'Bank',
        'quote_bank_account_name' => 'Account name',
        'quote_bank_account_number' => 'Account number',
        'quote_gcash_name' => 'GCash account name',
        'quote_gcash_number' => 'GCash number',
    ];

    /** @return array<string, string> every field, '' when not set */
    public static function get(): array
    {
        InboundMail::ensureTable();
        $rows = DB::table('app_secrets')->whereIn('key', array_keys(self::FIELDS))->pluck('value', 'key');

        return collect(self::FIELDS)->map(fn ($label, $key) => (string) ($rows[$key] ?? ''))->all();
    }

    public static function set(array $values): void
    {
        InboundMail::ensureTable();
        foreach (array_keys(self::FIELDS) as $key) {
            $v = trim((string) ($values[$key] ?? ''));
            $v === ''
                ? DB::table('app_secrets')->where('key', $key)->delete()
                : DB::table('app_secrets')->updateOrInsert(['key' => $key], ['value' => mb_substr($v, 0, 80), 'updated_at' => now(), 'created_at' => now()]);
        }
    }
}
