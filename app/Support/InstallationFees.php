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

    /**
     * What the materials of a package cost JFL Solar: every part at its inventory Unit Price (the cost staff keep in
     * the inventory sheet) times the package quantity, with the default choices of the package. Returns
     * [cost, number of parts without a Unit Price]; cost is null when the package or the inventory is missing.
     *
     * @return array{0: ?int, 1: int}
     */
    public static function materialsCost(string $slug): array
    {
        try {
            $pkg = \App\Models\Package::where('slug', $slug)->first();
            if (! $pkg) {
                return [null, 0];
            }
            $sum = 0.0;
            $missing = 0;
            foreach (StaffQuotes::packageSections($pkg)['sections'] as $sec) {
                foreach ($sec['lines'] as $l) {
                    if (($l['cost'] ?? null) === null) {
                        $missing++;
                    } else {
                        $sum += (float) $l['cost'] * (float) $l['qty'];
                    }
                }
            }

            return [$sum > 0 ? (int) round($sum) : null, $missing];
        } catch (\Throwable $e) {
            report($e);

            return [null, 0];
        }
    }

    /** @return array{rule: array, rows: list<array>, asOf: string, batteryUpgrade: int} */
    public static function data(): array
    {
        $rule = config('installation_fees.rule');
        $prices = PublicContent::snapshot()['packages']->pluck('price_php', 'slug');
        $rows = array_map(function (array $p) use ($rule, $prices) {
            $fee = self::fee($p, $rule);
            $price = $prices[$p['slug']] ?? null;

            $materials = $price ? (int) $price - $fee : null;
            [$cost, $uncosted] = self::materialsCost($p['slug']);

            return $p + ['fee' => $fee, 'price' => $price ? (int) $price : null, 'materials' => $materials, 'per_kwp' => $fee / $p['kwp'],
                'cost' => $cost, 'uncosted' => $uncosted, 'profit' => ($materials !== null && $cost !== null) ? $materials - $cost : null];
        }, config('installation_fees.packages'));

        return ['rule' => $rule, 'rows' => $rows, 'asOf' => (string) config('installation_fees.effective'), 'batteryUpgrade' => (int) config('installation_fees.battery_upgrade')];
    }
}
