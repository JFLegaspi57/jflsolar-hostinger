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

        return $rule['base'] + $p['panels'] * $rule['per_panel'] + max(0, $p['batteries'] - 1) * $rule['per_extra_battery']
            + ($p['kw'] >= $rule['large_from_kw'] ? $rule['large_extra'] : 0);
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
