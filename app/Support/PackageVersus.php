<?php

namespace App\Support;

use App\Models\Package;

/**
 * Introductory vs Full Package of the same size (e.g. 6kW Introductory vs 6kW Full), for the package pages.
 * The pair is found by slug: "<size>-introductory" and "<size>" (JF, 30 Dec 2026).
 */
final class PackageVersus
{
    /** @return array{intro: Package, full: Package, current: string, rows: list<array{0: string, 1: string, 2: string}>, fullPros: list<string>, introPros: list<string>, compare: string}|null */
    public static function for(Package $pkg): ?array
    {
        if (($pkg->package_type ?? '') !== 'installed_system') {
            return null;
        }
        $slug = (string) $pkg->slug;
        $isIntro = str_ends_with($slug, '-introductory');
        $partnerSlug = $isIntro ? substr($slug, 0, -strlen('-introductory')) : $slug.'-introductory';
        $partner = PublicContent::snapshot()['packages']->firstWhere('slug', $partnerSlug);
        if (! $partner || ($partner->package_type ?? '') !== 'installed_system') {
            return null;
        }
        [$intro, $full] = $isIntro ? [$pkg, $partner] : [$partner, $pkg];
        if (! ((float) $intro->price_php > 0 && (float) $full->price_php > 0)) {
            return null;
        }
        $ei = SolarEstimate::for($intro);
        $ef = SolarEstimate::for($full);
        if (! $ei || ! $ef) {
            return null;
        }
        $nf = fn ($v, $d = 0) => number_format((float) $v, $d);
        $pi = (float) $intro->price_php;
        $pf = (float) $full->price_php;
        $perKwpI = $pi / $ei['kwp'];
        $perKwpF = $pf / $ef['kwp'];
        $wI = self::tenYear($intro);
        $wF = self::tenYear($full);
        $warranty = fn (bool $ten) => $ten ? '10 years replacement on inverter and battery' : '5 years inverter, 5 years battery';
        $pct = fn ($a, $b) => $b > 0 ? round(($a - $b) / $b * 100) : 0;

        $rows = [
            ['Price (VAT exclusive)', '₱'.$nf($pi), '₱'.$nf($pf)],
            ['Inverter', self::part($intro, 'inverter'), self::part($full, 'inverter')],
            ['Solar panels', self::part($intro, 'panel').' ('.self::kwp($ei['kwp']).' kWp)', self::part($full, 'panel').' ('.self::kwp($ef['kwp']).' kWp)'],
            ['Battery', self::part($intro, 'battery'), self::part($full, 'battery')],
            ['Annual production', $nf($ei['annual_kwh']).' kWh', $nf($ef['annual_kwh']).' kWh'.($ef['annual_kwh'] > $ei['annual_kwh'] ? ' (+'.$pct($ef['annual_kwh'], $ei['annual_kwh']).'%)' : '')],
            ['Price per kWp', '₱'.$nf($perKwpI), '₱'.$nf($perKwpF)],
            ['Electricity production cost', '₱'.$nf($ei['cost_per_kwh'], 2).'/kWh', '₱'.$nf($ef['cost_per_kwh'], 2).'/kWh'],
            ['Return on investment', $nf($ei['payback'], 1).' years', $nf($ef['payback'], 1).' years'],
            ['Warranty', $warranty($wI), $warranty($wF)],
            ['Roof area needed', $nf($ei['area']).' m²', $nf($ef['area']).' m²'],
        ];

        $fullPros = [];
        $extraKwh = $ef['annual_kwh'] - $ei['annual_kwh'];
        $diff = $pf - $pi;
        if ($extraKwh > 0) {
            $extraCash = $extraKwh * (float) config('solar_estimate.tariff');
            $fullPros[] = 'About '.$nf($extraKwh).' kWh more a year, roughly ₱'.$nf($extraCash, 0).' more savings';
            if ($diff > 0) {
                $fullPros[] = 'The extra ₱'.$nf($diff).' pays for itself in about '.$nf($diff / $extraCash, 1).' years';
            }
        }
        if ($perKwpF < $perKwpI) {
            $fullPros[] = 'Lower price per kWp: ₱'.$nf($perKwpF).' instead of ₱'.$nf($perKwpI);
        }
        if ($ef['payback'] < $ei['payback']) {
            $fullPros[] = 'Faster return on investment: '.$nf($ef['payback'], 1).' instead of '.$nf($ei['payback'], 1).' years';
        }
        if ($wF && ! $wI) {
            $fullPros[] = 'Double warranty: 10 years replacement on the inverter and the battery';
            $fullPros[] = 'All-GoodWe system: one app and one brand for support';
        }
        if ((float) $full->battery_kwh > (float) $intro->battery_kwh + 0.5) {
            $fullPros[] = 'More battery storage: '.self::kwp((float) $full->battery_kwh).' kWh instead of '.self::kwp((float) $intro->battery_kwh).' kWh';
        }
        $introPros = [];
        if ($diff > 0) {
            $introPros[] = '₱'.$nf($diff).' lower starting price';
        }
        if ($ei['area'] < $ef['area']) {
            $introPros[] = 'Fits a smaller roof ('.$nf($ei['area']).' m²)';
        }

        return [
            'intro' => $intro, 'full' => $full, 'current' => $isIntro ? 'intro' : 'full',
            'rows' => $rows, 'fullPros' => $fullPros, 'introPros' => $introPros,
            'compare' => '/packages/compare?p='.rawurlencode($intro->slug).'&p='.rawurlencode($full->slug),
        ];
    }

    /** "10 × Jinko Solar 650W …" from the package's components (label contains $word). */
    private static function part(Package $p, string $word): string
    {
        foreach ((array) ($p->components ?? []) as $c) {
            $label = mb_strtolower((string) ($c['label'] ?? ''));
            if (str_contains($label, $word) && ! preg_match('/breaker|cable|lug|mccb|switch/', $label)) {
                $q = trim((string) ($c['quantity'] ?? ''));
                $d = trim((string) ($c['detail'] ?? '')) ?: (string) ($c['label'] ?? '');
                $d = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $d));

                return (preg_match('/^\d+$/', $q) && (int) $q > 1 ? $q.' × ' : '').$d;
            }
        }

        return '—';
    }

    private static function kwp(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2), '0'), '.');
    }

    /** GoodWe inverter + GoodWe Lynx battery: 10 years replacement on both. */
    private static function tenYear(Package $p): bool
    {
        $first = [];
        foreach ((array) ($p->components ?? []) as $c) {
            $first[mb_strtolower(trim((string) ($c['label'] ?? '')))] = mb_strtolower((string) (($c['products'] ?? [])[0] ?? ''));
        }
        $inv = $first['hybrid inverter'] ?? ($first['inverter'] ?? '');
        $bat = $first['battery'] ?? ($first['batteries'] ?? '');

        return str_starts_with($inv, 'goodwe-') && str_starts_with($bat, 'goodwe-lynx');
    }
}
