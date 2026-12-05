<?php

namespace App\Support;

/** Standard installation fee of each complete package, from one rule (config/installation_fees.php). Staff only. */
class InstallationFees
{
    public static function fee(array $p, array $rule): int
    {
        if (isset($p['fee'])) {
            return (int) $p['fee'];   // a package whose fee JF set by hand
        }

        return self::forKwp((float) $p['kwp'], $rule);
    }

    /** Fee for any system size: each bracket's ₱/watt applies only to the kWp inside that bracket. */
    public static function forKwp(float $kwp, array $rule): int
    {
        $fee = 0.0;
        $from = 0.0;
        foreach ($rule['brackets'] as [$upTo, $perWatt]) {
            $top = $upTo === null ? $kwp : min($kwp, (float) $upTo);
            if ($top > $from) {
                $fee += ($top - $from) * 1000 * $perWatt;
            }
            if ($upTo === null || $kwp <= $upTo) {
                break;
            }
            $from = (float) $upTo;
        }
        $step = max(1, (int) ($rule['round_to'] ?? 100));

        return (int) (round($fee / $step) * $step);
    }

    /** @return array{rule: array, rows: list<array>, asOf: string, batteryUpgrade: int} */
    public static function data(): array
    {
        $rule = config('installation_fees.rule');
        $prices = PublicContent::snapshot()['packages']->pluck('price_php', 'slug');
        $rows = array_map(function (array $p) use ($rule, $prices) {
            $fee = self::fee($p, $rule);
            $price = $prices[$p['slug']] ?? null;

            return $p + ['fee' => $fee, 'price' => $price ? (int) $price : null, 'materials' => $price ? (int) $price - $fee : null, 'per_kwp' => $fee / $p['kwp']];
        }, config('installation_fees.packages'));

        return ['rule' => $rule, 'rows' => $rows, 'asOf' => (string) config('installation_fees.effective'), 'batteryUpgrade' => (int) config('installation_fees.battery_upgrade')];
    }
}
