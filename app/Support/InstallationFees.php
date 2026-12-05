<?php

namespace App\Support;

/** Installation fee of each complete package, from one rule (config/installation_fees.php). Staff only. */
class InstallationFees
{
    /** @return array{rule: array, rows: list<array>, asOf: string} */
    public static function data(): array
    {
        $rule = config('installation_fees.rule');
        $rows = array_map(function (array $p) use ($rule) {
            $fee = $rule['base'] + $p['panels'] * $rule['per_panel'] + max(0, $p['batteries'] - 1) * $rule['per_extra_battery']
                + ($p['kw'] >= $rule['large_from_kw'] ? $rule['large_extra'] : 0);

            return $p + ['fee' => $fee, 'price' => $p['materials'] + $fee, 'diff' => $p['materials'] + $fee - $p['current'], 'per_kwp' => $fee / $p['kwp']];
        }, config('installation_fees.packages'));

        return ['rule' => $rule, 'rows' => $rows, 'asOf' => (string) config('installation_fees.as_of')];
    }
}
