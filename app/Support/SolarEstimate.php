<?php

namespace App\Support;

use App\Models\Package;

/**
 * Production forecast and financial analysis for a complete package, following
 * JFL Solar's method (see config/solar_estimate.php):
 *   annual production = kWp × sun hours × 365 × 80% − inverter W × 24 × 365 / 1000
 *   annual cash flow = annual production × grid tariff
 *   yearly return = annual cash flow ÷ investment; ROI (years) = investment ÷ annual cash flow
 *   production cost = investment ÷ (assessment period × annual production)
 *   CO2 avoided = annual production × emission factor; array surface = panels × length × width
 */
final class SolarEstimate
{
    /** $price overrides the package price (e.g. the estimated price of a customized setup). */
    public static function for(Package $pkg, ?float $price = null): ?array
    {
        $kwp = (float) ($pkg->array_kwp ?? 0);
        if (($pkg->package_type ?? '') !== 'installed_system' || $kwp <= 0) {
            return null;
        }
        $c = config('solar_estimate');
        $gross = $kwp * $c['sun_hours'] * 365;
        $pr = (float) ($c['performance_ratio'] ?? 1);
        $net = $gross * $pr;
        $inverter = $c['inverter_w'] * 24 * 365 / 1000;
        $annual = max(0, $net - $inverter);
        $panels = self::panels($pkg) ?? (int) round($kwp / $c['panel_kw']);
        $price = $price ?? (float) ($pkg->price_php ?? 0);
        $cash = $annual * $c['tariff'];

        return [
            'kwp' => $kwp,
            'panels' => $panels,
            'inverters' => self::count($pkg, 'inverter') ?? 1,
            'batteries' => self::count($pkg, 'battery'),
            'monthly_kwh' => $annual / 12,
            'gross_kwh' => $gross,
            'performance_ratio' => $pr,
            'net_kwh' => $net,
            'inverter_kwh' => $inverter,
            'annual_kwh' => $annual,
            'price' => $price,
            'cash_flow' => $cash,
            'yearly_return' => $price > 0 ? $cash / $price : null,
            'irr' => $price > 0 ? self::irr($price, $cash, (int) $c['years']) : null,
            'payback' => $price > 0 ? $price / $cash : null,
            'cost_per_kwh' => $price > 0 ? $price / ($c['years'] * $annual) : null,
            'panel_area' => $c['panel_length'] * $c['panel_width'],
            'area' => $panels * $c['panel_length'] * $c['panel_width'],
            'co2' => $annual * $c['co2_per_kwh'],
        ];
    }

    /**
     * Internal rate of return: the rate r at which the investment equals the present value of the
     * yearly cash flows over the assessment period (price = Σ cash ÷ (1 + r)^t, t = 1…years).
     */
    public static function irr(float $price, float $cash, int $years): ?float
    {
        if ($price <= 0 || $cash <= 0 || $cash * $years <= $price) {
            return null;
        }
        $pv = fn (float $r) => array_sum(array_map(fn ($t) => $cash / ((1 + $r) ** $t), range(1, $years)));
        [$lo, $hi] = [0.0, 10.0];
        for ($i = 0; $i < 200; $i++) {
            $mid = ($lo + $hi) / 2;
            $pv($mid) > $price ? $lo = $mid : $hi = $mid;
        }

        return ($lo + $hi) / 2;
    }

    /** Quantity of the first component whose label contains $word (e.g. "inverter", "battery"). */
    private static function count(Package $pkg, string $word): ?int
    {
        foreach ((array) ($pkg->components ?? []) as $c) {
            $label = mb_strtolower((string) ($c['label'] ?? ''));
            if (preg_match('/^'.preg_quote($word, '/').'|\s'.preg_quote($word, '/').'/', $label) && ! str_contains($label, 'breaker') && preg_match('/^\d+$/', trim((string) ($c['quantity'] ?? '')))) {
                return (int) $c['quantity'];
            }
        }

        return null;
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
