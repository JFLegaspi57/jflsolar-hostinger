<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Price changes that switch on by themselves at a set time (no cron needed): the first request after the
 * time updates the products once, then never again. Only the listed products change; packages keep their
 * own prices. A product is skipped if its price was changed by hand in the meantime (no longer the old price).
 *
 * Jan 2, 2027 (owner decision, Dec 23, 2026): GoodWe hybrid inverters up to the inventory selling price;
 * the 16kW stays at its ₱106,000 introductory price; packages untouched.
 */
class ScheduledPrices
{
    private const CHANGES = [
        // Dec 26, 2026 (owner decision): GoodWe 16kW hybrid inverter lowered to ₱99,500 (old ₱106,000 shown crossed out).
        'goodwe16-2026-12-26' => [
            'at' => '2026-12-26T00:00:00Z',
            'products' => ['goodwe-gw16k-es-g30-hybrid-inverter' => [106000, 99500]],
        ],
        'goodwe-2027-01-02' => [
            'at' => '2027-01-01T16:00:00Z', // Jan 2, 2027, 00:00 Philippine time
            'products' => [
                // slug => [old price, new price]
                'goodwe-gw6000-es-c10-hybrid-inverter' => [40000, 42500],
                'goodwe-gw8000-es-c10-hybrid-inverter' => [55000, 57500],
                'goodwe-gw10000-es-c10-hybrid-inverter' => [66000, 68500],
                'goodwe-gw12000-es-c10-hybrid-inverter' => [72000, 74500],
            ],
        ],
    ];

    public static function applyDue(): void
    {
        foreach (self::CHANGES as $key => $change) {
            if (time() < strtotime($change['at']) || Cache::get('scheduled_prices_'.$key)) {
                continue;
            }
            try {
                InboundMail::ensureTable();
                $flag = 'scheduled_prices_'.$key;
                if (! DB::table('app_secrets')->where('key', $flag)->exists()) {
                    DB::transaction(function () use ($change, $flag) {
                        foreach ($change['products'] as $slug => [$old, $new]) {
                            DB::table('products')->where('slug', $slug)->where('price_php', $old)
                                ->update(['price_php' => $new, 'updated_at' => now()]);
                        }
                        DB::table('app_secrets')->insert(['key' => $flag, 'value' => now()->toIso8601String(), 'created_at' => now(), 'updated_at' => now()]);
                    });
                    PublicContent::flush();
                }
                Cache::forever('scheduled_prices_'.$key, true);
            } catch (\Throwable $e) {
                report($e);
            }
        }
    }
}
