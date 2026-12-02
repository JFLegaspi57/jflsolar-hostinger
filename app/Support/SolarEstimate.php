<?php

namespace App\Support;

use App\Models\Package;

/**
 * Production forecast and financial analysis for a complete package, following
 * JFL Solar's method (see config/solar_estimate.php):
 *   annual production = kWp × sun hours × 365 − inverter W × 24 × 365 / 1000
 *   annual cash flow = annual production × grid tariff
 *   yearly return = annual cash flow ÷ investment; ROI (years) = investment ÷ annual cash flow
 *   production cost = investment ÷ (assessment period × annual production)
 *   CO2 avoided = annual production × emission factor; array surface = panels × length × width
 */
final class SolarEstimate
{
    public static function for(Package $pkg): ?array
    {
        $kwp = (float) ($pkg->array_kwp ?? 0);
        if (($pkg->package_type ?? '') !== 'installed_system' || $kwp <= 0) {
            return null;
        }
        $c = config('solar_estimate');
        $gross = $kwp * $c['sun_hours'] * 365;
        $inverter = $c['inverter_w'] * 24 * 365 / 1000;
        $annual = max(0, $gross - $inverter);
        $panels = self::panels($pkg) ?? (int) round($kwp / $c['panel_kw']);
        $price = (float) ($pkg->price_php ?? 0);
        $cash = $annual * $c['tariff'];

        return [
            'kwp' => $kwp,
            'panels' => $panels,
            'gross_kwh' => $gross,
            'inverter_kwh' => $inverter,
            'annual_kwh' => $annual,
            'price' => $price,
            'cash_flow' => $cash,
            'yearly_return' => $price > 0 ? $cash / $price : null,
            'payback' => $price > 0 ? $price / $cash : null,
            'cost_per_kwh' => $price > 0 ? $price / ($c['years'] * $annual) : null,
            'panel_area' => $c['panel_length'] * $c['panel_width'],
            'area' => $panels * $c['panel_length'] * $c['panel_width'],
            'co2' => $annual * $c['co2_per_kwh'],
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
