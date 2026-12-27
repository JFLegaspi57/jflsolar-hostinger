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
    private const MAIN = '/inverter|solar panel|^batter(y|ies)$/i';  // not battery cables, lugs or breakers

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
            // Only the product shown in the Components list (the first one found), not the alternatives (JF, 27 Dec 2026).
            $p = collect($c['products'] ?? [])->map(fn ($slug) => $bySlug->get($slug))->filter()->first();
            if ($p && (! empty($p->datasheet) || ! empty($p->manual)) && ! isset($seen[$p->id])) {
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
