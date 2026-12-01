<?php

namespace App\Support;

use App\Models\Package;

/**
 * Datasheets of a package's main components (hybrid inverter, solar panels, battery), for
 * download on the package page. Taken from the products linked to each main component line
 * (4th column of the admin Components field); products that are hidden, currently
 * unavailable or have no datasheet are left out.
 */
final class PackageDatasheets
{
    private const MAIN = '/inverter|panel|batter/i';

    /** @return list<array{label: string, products: list<\App\Models\Product>}> */
    public static function for(Package $pkg): array
    {
        if (empty($pkg->components)) {
            return [];
        }
        $bySlug = PublicContent::snapshot()['products']->keyBy('slug');
        $seen = [];
        $groups = [];
        foreach ($pkg->components as $c) {
            $label = trim((string) ($c['label'] ?? ''));
            if (! preg_match(self::MAIN, $label)) {
                continue;
            }
            $products = [];
            foreach ($c['products'] ?? [] as $slug) {
                $p = $bySlug->get($slug);
                if (! $p || empty($p->datasheet) || ($p->availability ?? '') === 'unavailable' || isset($seen[$p->id])) {
                    continue;
                }
                $seen[$p->id] = true;
                $products[] = $p;
            }
            if ($products) {
                $groups[] = ['label' => $label, 'products' => $products];
            }
        }

        return $groups;
    }
}
