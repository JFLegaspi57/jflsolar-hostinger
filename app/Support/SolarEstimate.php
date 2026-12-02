<?php

namespace App\Support;

use App\Models\Package;

/** Production forecast and simple financial figures for a complete package (see config/solar_estimate.php). */
final class SolarEstimate
{
    /**
     * @return array{annual_kwh: float, kwp: float, cost_per_kwh: ?float, payback_low: ?float, payback_high: ?float, area: float, co2: float, monthly_savings: float}|null
     */
    public static function for(Package $pkg): ?array
    {
        $kwp = (float) ($pkg->array_kwp ?? 0);
        if (($pkg->package_type ?? '') !== 'installed_system' || $kwp <= 0) {
            return null;
        }
        $c = config('solar_estimate');
        $annual = $kwp * $c['yield'];
        $life = 0.0;
        for ($t = 1; $t <= $c['years']; $t++) {
            $life += 1 - $c['first_year_loss'] - $c['yearly_loss'] * ($t - 1);
        }
        $panels = self::panels($pkg) ?? (int) round($kwp / $c['panel_kw']);
        $price = (float) ($pkg->price_php ?? 0);
        $full = $annual * $c['tariff'];
        $mixed = $annual * ($c['self_use'] * $c['tariff'] + (1 - $c['self_use']) * $c['export_credit']);

        return [
            'panels' => $panels,
            'life_factor' => $life,
            'price' => $price,
            'full_savings' => $full,
            'mixed_rate' => $c['self_use'] * $c['tariff'] + (1 - $c['self_use']) * $c['export_credit'],
            'mixed_savings' => $mixed,
            'annual_kwh' => $annual,
            'kwp' => $kwp,
            'cost_per_kwh' => $price > 0 ? $price / ($annual * $life) : null,
            'payback_low' => $price > 0 ? $price / $full : null,
            'payback_high' => $price > 0 ? $price / $mixed : null,
            'area' => $panels * $c['panel_area'],
            'co2' => $annual * $c['co2_per_kwh'],
            'monthly_savings' => $full / 12,
        ];
    }

    /** Number of solar panels from the package's "Solar panels" component line. */
    private static function panels(Package $pkg): ?int
    {
        foreach ((array) ($pkg->components ?? []) as $c) {
            if (stripos((string) ($c['label'] ?? ''), 'solar panel') !== false && preg_match('/^\d+$/', trim((string) ($c['quantity'] ?? '')))) {
                return (int) $c['quantity'];
            }
        }

        return null;
    }
}
