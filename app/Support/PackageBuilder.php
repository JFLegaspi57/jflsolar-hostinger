<?php

namespace App\Support;

use App\Models\Package;

/**
 * "Build your package": a package's components that are linked to products sold online
 * (4th column of the admin Components field). Customers see each part's own price, pick
 * between the linked products, change quantities (0 = leave it out) and add the parts to
 * the basket as separate products, priced from the live catalog.
 */
final class PackageBuilder
{
    /**
     * @return list<array{index: int, label: string, detail: string, quantity: int, options: list<\App\Models\Product>}>
     */
    public static function lines(Package $pkg): array
    {
        // Complete (installed) packages are customized with PackageCustomizer, never sold through the basket.
        if (! Shop::visible() || empty($pkg->components) || ($pkg->package_type ?? '') === 'installed_system') {
            return [];
        }
        $bySlug = Shop::catalog()->keyBy('slug');
        $lines = [];
        foreach (array_values($pkg->components) as $i => $c) {
            $options = collect($c['products'] ?? [])->map(fn ($slug) => $bySlug->get($slug))->filter()->values()->all();
            if (! $options) {
                continue;
            }
            $lines[] = [
                'index' => $i,
                'label' => (string) ($c['label'] ?? ''),
                'detail' => (string) ($c['detail'] ?? ''),
                'quantity' => self::defaultQuantity($c['quantity'] ?? null),
                'options' => $options,
            ];
        }

        return $lines;
    }

    /** Build Your Own page: main part categories, label and starting quantity. */
    public const CUSTOM_PARTS = [
        'inverters' => ['Hybrid Inverter', 1],
        'solar-panels' => ['Solar Panels', 10],
        'batteries' => ['Battery', 1],
    ];

    /**
     * Lines for the Build Your Own page: every product sold online in each main category
     * (cheapest first), starting from a typical small system the customer then changes.
     */
    /**
     * @param  array<string, array{0: string, 1: int}>  $preset  category slug => [product slug, quantity]
     *                                                         (from the PV Calculator); that product becomes the default.
     */
    public static function customLines(array $preset = []): array
    {
        if (! Shop::visible()) {
            return [];
        }
        $products = Shop::catalog();
        $categories = PublicContent::snapshot()['categories']->keyBy('slug');
        $lines = [];
        $i = 0;
        foreach (self::CUSTOM_PARTS as $slug => [$label, $qty]) {
            $category = $categories->get($slug);
            $options = $category ? $products->where('category_id', $category->id)->sortBy(fn ($p) => [(float) $p->price_php, mb_strtolower($p->name)])->values() : collect();
            if (isset($preset[$slug])) {
                [$pick, $count] = $preset[$slug];
                $chosen = $options->firstWhere('slug', $pick);
                if ($chosen) {
                    $options = $options->reject(fn ($p) => $p->id === $chosen->id)->prepend($chosen)->values();
                }
                $qty = Shop::clampQuantity($count);
            }
            if ($options->isNotEmpty()) {
                $lines[] = ['index' => $i, 'label' => $label, 'detail' => '', 'quantity' => $qty, 'options' => $options->all()];
            }
            $i++;
        }

        return $lines;
    }

    /** Size in kW, kWh or W read from a product's name or model ("6kW …", "16.5kWh …", "620W …"). */
    public static function rating(\App\Models\Product $p, string $unit): ?float
    {
        $text = $p->name.' '.$p->model;
        $re = match ($unit) {
            'kW' => '/(\d+(?:\.\d+)?)\s*kW(?!h)/i',
            'kWh' => '/(\d+(?:\.\d+)?)\s*kWh/i',
            default => '/(\d{3,4})\s*W(?!h)\b/i',
        };

        return preg_match($re, $text, $m) ? (float) $m[1] : null;
    }

    /**
     * Turn a PV Calculator result into a Build Your Own preset: the products we sell that fit
     * the recommended inverter, panels and battery. Empty when nothing suitable is sold online.
     *
     * @return array<string, array{0: string, 1: int}>
     */
    public static function presetFromCalculator(array $in, array $r): array
    {
        if (! Shop::visible()) {
            return [];
        }
        $products = Shop::catalog();
        $cats = PublicContent::snapshot()['categories']->keyBy('slug');
        $in_ = fn (string $slug) => ($c = $cats->get($slug)) ? $products->where('category_id', $c->id)->values() : collect();
        $preset = [];

        // Inverter: the smallest one sold that covers the recommended size (hybrid for hybrid/off-grid).
        $needKw = (float) ($r['inverter']['kw'] ?? 0) * max(1, (int) ($r['inverter']['count'] ?? 1));
        $inverters = $in_('inverters')->map(fn ($p) => [$p, self::rating($p, 'kW')])->filter(fn ($x) => $x[1] > 0)
            ->filter(fn ($x) => ($in['type'] ?? '') === 'offgrid' ? true : ! str_contains(mb_strtolower($x[0]->name), 'off-grid'))
            ->sortBy(fn ($x) => [$x[1], (float) $x[0]->price_php])->values();
        if ($inverters->isNotEmpty() && $needKw > 0) {
            $fit = $inverters->first(fn ($x) => $x[1] >= $needKw - 0.01);
            [$p, $kw] = $fit ?? $inverters->last();
            $preset['inverters'] = [$p->slug, $fit ? 1 : (int) ceil($needKw / $kw)];
        }

        // Panels: the wattage chosen in the calculator if we sell it, else the closest; enough for the kWp.
        $panels = $in_('solar-panels')->map(fn ($p) => [$p, self::rating($p, 'W')])->filter(fn ($x) => $x[1] > 0)
            ->sortBy(fn ($x) => [abs($x[1] - (float) ($in['panel'] ?? 620)), (float) $x[0]->price_php])->values();
        if ($panels->isNotEmpty() && ($r['kwp'] ?? 0) > 0) {
            [$p, $w] = $panels->first();
            $preset['solar-panels'] = [$p->slug, (int) max(1, ceil($r['kwp'] * 1000 / $w - 0.001))];
        }

        // Battery: none for grid-tied; else the model that covers the kWh for the lowest total price.
        $needKwh = (float) ($r['battery'] ?? 0);
        $units = fn (float $kwh) => $needKwh > 0 ? (int) max(1, ceil($needKwh / $kwh - 0.05)) : 1;
        $batteries = $in_('batteries')->map(fn ($p) => [$p, self::rating($p, 'kWh')])->filter(fn ($x) => $x[1] > 0)
            ->sortBy(fn ($x) => [$units($x[1]) * (float) $x[0]->price_php, -$x[1]])->values();
        if ($batteries->isNotEmpty()) {
            [$p, $kwh] = $batteries->first();
            $preset['batteries'] = [$p->slug, $needKwh > 0 ? $units($kwh) : 0];
        }

        return $preset;
    }

    /** /packages/build-your-own link carrying a preset. */
    public static function presetUrl(array $preset, array $summary = []): string
    {
        $q = [];
        foreach (['inverters' => ['inverter', 'iq'], 'solar-panels' => ['panel', 'pq'], 'batteries' => ['battery', 'bq']] as $slug => [$k, $qk]) {
            if (isset($preset[$slug])) {
                $q[$k] = $preset[$slug][0];
                $q[$qk] = $preset[$slug][1];
            }
        }

        return '/packages/build-your-own?'.http_build_query($q + $summary).'#build';
    }

    /** Read a preset back from the Build Your Own query string. */
    public static function presetFromQuery(array $query): array
    {
        $preset = [];
        foreach (['inverters' => ['inverter', 'iq'], 'solar-panels' => ['panel', 'pq'], 'batteries' => ['battery', 'bq']] as $slug => [$k, $qk]) {
            $pick = is_string($query[$k] ?? null) && preg_match('/^[a-z0-9-]{1,160}$/', $query[$k]) ? $query[$k] : null;
            $qty = isset($query[$qk]) && is_string($query[$qk]) && ctype_digit($query[$qk]) ? (int) $query[$qk] : null;
            if ($pick !== null && $qty !== null) {
                $preset[$slug] = [$pick, $qty];
            }
        }

        return $preset;
    }

    /** Product categories offered as optional add-ons under "Build your package", in this order. */
    public const ADDON_CATEGORIES = ['mounting-hardware', 'wire-and-cables', 'dc-safety-devices', 'ac-safety-devices', 'accessories'];

    /**
     * Optional add-ons: every sellable product in the add-on categories (not already a main part),
     * grouped by category.
     *
     * @param  list<array>  $lines  from lines()
     * @return list<array{category: \App\Models\ProductCategory, products: list<\App\Models\Product>}>
     */
    public static function addons(array $lines): array
    {
        if (! $lines) {
            return [];
        }
        $taken = collect($lines)->flatMap(fn ($l) => collect($l['options'])->pluck('id'))->all();
        $products = Shop::catalog()->reject(fn ($p) => in_array($p->id, $taken, true));
        $categories = PublicContent::snapshot()['categories']->keyBy('slug');
        $groups = [];
        foreach (self::ADDON_CATEGORIES as $slug) {
            $category = $categories->get($slug);
            if (! $category) {
                continue;
            }
            $items = $products->where('category_id', $category->id)->sortBy(fn ($p) => mb_strtolower($p->name), SORT_NATURAL)->values()->all();
            if ($items) {
                $groups[] = ['category' => $category, 'products' => $items];
            }
        }

        return $groups;
    }

    /**
     * Recommended mounting per number of solar panels (owner's rule):
     * product slug => [label, quantity per panel, fixed quantity, rule shown to customers].
     */
    public const MOUNTING = [
        'railing' => ['Railings', 1, 0, '1 per panel'],
        'splice-connector' => ['Splice connectors', 0.8, 0, '8 per 10 railings'],
        'l-foot' => ['L-feet', 3, 0, '3 per railing'],
        'mid-clamp' => ['Mid clamps', 2, 0, '2 per panel'],
        'end-clamp' => ['End clamps', 0, 4, '4 per system'],
        'ground-lug' => ['Ground lugs', 0.6, 0, '6 per 10 panels'],
    ];

    /** Quantity for N panels: per-panel rate (rounded up) + fixed. */
    public static function mountingQty(float $per, int $fixed, int $panels): int
    {
        return $panels < 1 ? 0 : (int) ceil(round($per * $panels, 6)) + $fixed;
    }

    /** @return list<array{slug: string, label: string, quantity: int, rule: string}> for N panels */
    public static function mountingFor(int $panels): array
    {
        if ($panels < 1) {
            return [];
        }

        return array_map(fn ($slug, $r) => ['slug' => $slug, 'label' => $r[0], 'quantity' => self::mountingQty($r[1], $r[2], $panels), 'rule' => $r[3]], array_keys(self::MOUNTING), self::MOUNTING);
    }

    /** Index of the builder line that holds the solar panels, if any. */
    public static function panelLine(array $lines): ?int
    {
        $cat = PublicContent::snapshot()['categories']->firstWhere('slug', 'solar-panels');
        foreach ($lines as $l) {
            if ($cat && ($l['options'][0]->category_id ?? null) === $cat->id) {
                return $l['index'];
            }
        }

        return null;
    }

    /**
     * Mounting products on sale among the add-ons, with their per-panel rule.
     *
     * @return list<array{product: \App\Models\Product, per: float, fixed: int, rule: string}>
     */
    public static function mountingProducts(array $addons): array
    {
        $bySlug = collect($addons)->flatMap(fn ($g) => $g['products'])->keyBy('slug');
        $out = [];
        foreach (self::MOUNTING as $slug => [$label, $per, $fixed, $rule]) {
            if ($p = $bySlug->get($slug)) {
                $out[] = ['product' => $p, 'per' => $per, 'fixed' => $fixed, 'rule' => $rule];
            }
        }

        return $out;
    }

    /** "10 pcs" → 10, "1 unit" → 1, empty → 1. */
    public static function defaultQuantity(?string $text): int
    {
        return preg_match('/\d+/', (string) $text, $m) ? max(1, Shop::clampQuantity($m[0])) : 1;
    }

    /**
     * Duo/Trio combos: what the parts cost when bought one by one, at their default choices and quantities
     * (published products, also those currently unavailable), at the old price where a product's price was
     * lowered (Product::WAS_PRICES). Shown crossed out above the package price. 0 when a part can't be priced.
     */
    public static function partsWasTotal(Package $pkg, bool $oldPrices = true): float
    {
        if (empty($pkg->components)) {
            return 0.0;
        }
        $bySlug = PublicContent::snapshot()['products']->keyBy('slug');
        $sum = 0.0;
        foreach (array_values($pkg->components) as $c) {
            $first = collect($c['products'] ?? [])->map(fn ($slug) => $bySlug->get($slug))->filter()->first();
            if (! $first) {
                return 0.0;
            }
            $unit = (float) (($oldPrices ? \App\Models\Product::WAS_PRICES[$first->slug] ?? null : null) ?? $first->price_php);
            $sum += $unit * self::defaultQuantity($c['quantity'] ?? null);
        }

        return $sum;
    }

    /** Price of the parts at their default choices and quantities. */
    public static function defaultTotal(array $lines): float
    {
        return array_sum(array_map(fn ($l) => (float) $l['options'][0]->price_php * $l['quantity'], $lines));
    }

    /**
     * What the customer chose in a package builder form: main parts (product[i], quantity[i]) and add-ons (addon[id]).
     *
     * @return array{items: list<array{product: \App\Models\Product, qty: int}>, error: ?string}
     */
    public static function selection(\Illuminate\Http\Request $request, array $lines): array
    {
        $chosen = (array) $request->input('product', []);
        $quantities = (array) $request->input('quantity', []);
        $items = [];
        foreach ($lines as $line) {
            $i = $line['index'];
            $qty = Shop::clampQuantity($quantities[$i] ?? 0);
            if ($qty < 1) {
                continue;   // the customer left this part out
            }
            $product = collect($line['options'])->firstWhere('id', (string) ($chosen[$i] ?? '')) ?? (count($line['options']) === 1 ? $line['options'][0] : null);
            if (! $product) {
                return ['items' => [], 'error' => 'Please choose a '.mb_strtolower($line['label']).'.'];
            }
            $items[] = ['product' => $product, 'qty' => $qty];
        }
        // Optional add-ons (mounting, cables, protection devices, accessories): addon[product id] = quantity.
        $addonProducts = collect(self::addons($lines))->flatMap(fn ($g) => $g['products'])->keyBy('id');
        foreach ((array) $request->input('addon', []) as $id => $qty) {
            $product = $addonProducts->get((string) $id);
            $qty = Shop::clampQuantity($qty);
            if ($product && $qty > 0) {
                $items[] = ['product' => $product, 'qty' => $qty];
            }
        }

        return ['items' => $items, 'error' => $items ? null : 'Please set a quantity of at least 1 for one of the parts.'];
    }
}
