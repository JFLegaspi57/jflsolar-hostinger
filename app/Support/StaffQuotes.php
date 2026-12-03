<?php

namespace App\Support;

use App\Models\Package;
use App\Models\Product;
use App\Models\StaffQuote;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Admin → Quotations: staff make any kind of quotation in JFL Solar's standard template
 * (logo header, numbered sections, notes, Mode of Payment, footer with Bank/GCash details on the last page).
 * Each line has a client price and an optional cost (the inventory Unit Price) for the Office Copy.
 */
final class StaffQuotes
{
    public const KINDS = [
        'supply' => 'Supply only (materials, pickup)',
        'installed' => 'Supply & installation (installed PV system)',
        'service' => 'Services (installation, repair, inspection, training)',
    ];

    public const MAX_SECTIONS = 20;

    public const MAX_LINES = 150;

    private const TABLES_KEY = 'staff-quote-tables-v1';

    public static function ensureTables(): void
    {
        if (Cache::get(self::TABLES_KEY)) {
            return;
        }
        try {
            if (! Schema::hasTable('staff_quotes')) {
                Schema::create('staff_quotes', function (Blueprint $t) {
                    $t->id();
                    $t->string('number', 40)->unique();
                    $t->string('kind', 20)->default('supply');
                    $t->string('title', 200);
                    $t->string('client_name', 160)->nullable();
                    $t->string('client_contact', 200)->nullable();
                    $t->string('client_location', 200)->nullable();
                    $t->string('reference', 300)->nullable();
                    $t->date('quote_date');
                    $t->json('sections')->nullable();
                    $t->string('price_mode', 10)->default('itemized');   // itemized | lump
                    $t->decimal('package_price', 14, 2)->nullable();
                    $t->decimal('discount', 14, 2)->nullable();
                    $t->boolean('add_vat')->default(false);
                    $t->json('notes')->nullable();
                    $t->string('created_by', 120)->nullable();
                    $t->string('updated_by', 120)->nullable();
                    $t->timestamps();
                    $t->index('quote_date');
                });
            }
        } catch (\Throwable $e) {
            if (! Schema::hasTable('staff_quotes')) {
                throw $e;
            }
        }
        Cache::forever(self::TABLES_KEY, true);
    }

    /** Default note texts for a kind of quotation (staff can change them on each quotation). */
    public static function defaultNotes(string $kind): array
    {
        return match ($kind) {
            'installed' => [
                'not_included' => "Electrical upgrades, new main panel or meter base work\nNet-metering application fees\nStructural roof repairs or reinforcement\nItems not listed in this quotation\nVAT (prices are VAT exclusive)",
                'warranty' => "Inverter, solar panels and battery: manufacturer's warranty\nFREE technical support on settings and troubleshooting",
                'availability_title' => 'Installation and Schedule',
                'availability' => 'All items are subject to stock availability. The installation schedule is confirmed after the site ocular inspection and the down payment.',
                'payment' => 'Payment terms: 60% down payment and 40% upon completion. No installment plans; credit card payment is accepted.',
                'remarks' => '',
            ],
            'service' => [
                'not_included' => "Materials and parts unless listed\nTransportation outside Cavite and Metro Manila unless listed\nVAT (prices are VAT exclusive)",
                'warranty' => "FREE technical support on settings and troubleshooting",
                'availability_title' => 'Schedule',
                'availability' => 'The schedule is confirmed with our JFL Solar Sales Staff at 0969 471 2098.',
                'payment' => 'Full payment upon completion of the service.',
                'remarks' => '',
            ],
            default => [
                'not_included' => "Delivery or shipping\nInstallation, testing and commissioning\nItems not listed in this quotation\nVAT (prices are VAT exclusive)",
                'warranty' => "Manufacturer's warranty of each item applies\nFREE technical support on settings and troubleshooting",
                'availability_title' => 'Availability and Pickup',
                'availability' => 'All items are subject to stock availability. Pickup at our Dasmariñas, Cavite warehouse.',
                'payment' => 'Full payment before release/delivery. No cash on delivery (COD).',
                'remarks' => '',
            ],
        };
    }

    /** Next running number for the day: JFL-Q-YYYYMMDD-NN (NN counts every quotation of that day). */
    public static function nextNumber(\DateTimeInterface $date): string
    {
        $prefix = 'JFL-Q-'.$date->format('Ymd').'-';
        $used = StaffQuote::query()->where('number', 'like', $prefix.'%')->pluck('number')
            ->map(fn ($n) => (int) substr((string) $n, strlen($prefix)))->max() ?? 0;

        return $prefix.str_pad((string) ($used + 1), 2, '0', STR_PAD_LEFT);
    }

    /**
     * What staff can pick in the editor: every website product (selling price and cost from the inventory
     * sheet when the product is linked to a sheet row, else the website price), then the inventory items
     * that are not website products (e.g. breakers, cables, mounting parts).
     */
    public static function productChoices(): array
    {
        $inv = InventorySync::prices();
        $byProduct = (array) ($inv['products'] ?? []);
        $out = [];
        $linkedNames = [];
        foreach (Product::query()->orderBy('name')->get(['id', 'name', 'brand', 'model', 'price_php', 'availability']) as $p) {
            $i = $byProduct[$p->id] ?? null;
            if ($i) {
                $linkedNames[mb_strtolower($i['name'])] = true;
            }
            $web = $p->price_php !== null && (float) $p->price_php > 0 ? round((float) $p->price_php, 2) : null;
            $out[] = [
                'id' => $p->id, 'name' => self::productName($p), 'model' => trim((string) $p->model),
                'price' => $i['selling'] ?? $web, 'cost' => $i['cost'] ?? null,
                'unit' => Shop::perMetre($p) ? 'm' : 'pc', 'stock' => $i['qty'] ?? null,
                'src' => $i ? 'inventory' : 'website',
            ];
        }
        foreach ((array) ($inv['items'] ?? []) as $i) {
            if (isset($linkedNames[mb_strtolower($i['name'])])) {
                continue;
            }
            $out[] = ['id' => null, 'name' => $i['name'], 'model' => '', 'price' => $i['selling'], 'cost' => $i['cost'], 'unit' => $i['unit'] !== '' ? $i['unit'] : 'pc', 'stock' => $i['qty'], 'src' => 'inventory'];
        }

        return $out;
    }

    /** When the inventory prices were last received (null = the sheet has not sent prices yet). */
    public static function pricesAt(): ?string
    {
        return InventorySync::prices()['at'] ?? null;
    }

    public static function productName(Product $p): string
    {
        $brand = trim((string) $p->brand);
        $model = trim((string) $p->model);

        return trim(($brand !== '' && $brand !== 'Generic' && ! str_starts_with($p->name, $brand) ? $brand.' ' : '').$p->name.($model !== '' && ! str_contains($p->name, $model) ? ' ('.$model.')' : ''));
    }

    /** Sections of a package's downloadable quotation (config/package_quotations.php or its components). */
    public static function fromPackage(Package $pkg): array
    {
        $q = config('package_quotations.'.$pkg->slug);
        $sections = [];
        if ($q && ! empty($q['sections'])) {
            foreach ($q['sections'] as $title => $items) {
                $sections[] = ['title' => $title, 'lines' => array_map(fn ($it) => [
                    'desc' => (string) $it[0], 'note' => (string) ($it[1] ?? ''), 'qty' => (float) ($it[2] ?? 1), 'unit' => (string) ($it[3] ?? 'pc'), 'price' => null, 'cost' => null,
                ], $items)];
            }
        } else {
            $lines = [];
            foreach ((array) $pkg->components as $c) {
                $qty = trim((string) ($c['quantity'] ?? ''));
                $isNum = is_numeric($qty);
                $lines[] = ['desc' => (string) ($c['label'] ?? ''), 'note' => (string) ($c['detail'] ?? ''), 'qty' => $isNum ? (float) $qty : 1, 'unit' => $isNum ? 'pc' : ($qty !== '' ? $qty : 'lot'), 'price' => null, 'cost' => null];
            }
            $sections[] = ['title' => 'Main Components', 'lines' => $lines];
        }

        return [
            'title' => $q['subject'] ?? $pkg->name,
            'reference' => $q['reference'] ?? '',
            'kind' => $pkg->package_type === 'installed_system' ? 'installed' : 'supply',
            'sections' => $sections,
            'package_price' => $pkg->price_php !== null ? (float) $pkg->price_php : null,
        ];
    }

    /** Cleans the sections posted by the editor (JSON). */
    public static function cleanSections(mixed $json): array
    {
        $raw = is_string($json) ? json_decode($json, true) : $json;
        $out = [];
        $count = 0;
        foreach (array_slice(is_array($raw) ? $raw : [], 0, self::MAX_SECTIONS) as $s) {
            $lines = [];
            foreach ((array) ($s['lines'] ?? []) as $l) {
                if ($count >= self::MAX_LINES) {
                    break;
                }
                $desc = Inquiries::clean($l['desc'] ?? '', 300);
                if ($desc === '') {
                    continue;
                }
                $num = fn ($v, $max) => is_numeric($v) && (float) $v >= 0 ? min($max, round((float) $v, 2)) : null;
                $lines[] = [
                    'product_id' => is_string($l['product_id'] ?? null) && preg_match('/^[0-9a-f-]{36}$/', $l['product_id']) ? $l['product_id'] : null,
                    'desc' => $desc,
                    'note' => Inquiries::clean($l['note'] ?? '', 200),
                    'qty' => $num($l['qty'] ?? 1, 1000000) ?? 1,
                    'unit' => Inquiries::clean($l['unit'] ?? '', 20),
                    'price' => $num($l['price'] ?? null, 100000000),
                    'cost' => $num($l['cost'] ?? null, 100000000),
                    'free' => ! empty($l['free']),
                ];
                $count++;
            }
            $title = Inquiries::clean($s['title'] ?? '', 120);
            if ($lines || $title !== '') {
                $out[] = ['title' => $title !== '' ? $title : 'Items', 'lines' => $lines];
            }
        }

        return $out;
    }

    /**
     * Amounts of a quotation. Each line gets its selling amount ('amount', null = to be quoted) and its cost
     * amount ('cost_amount', from the inventory Unit Price, for the Office Copy). Free lines count as zero.
     */
    public static function totals(StaffQuote $q): array
    {
        $lump = $q->price_mode === 'lump';
        $sections = [];
        $sum = 0.0;
        $costSum = 0.0;
        $unpriced = 0;
        $uncosted = 0;
        foreach ((array) $q->sections as $s) {
            $sub = 0.0;
            $costSub = 0.0;
            $lines = [];
            foreach ((array) ($s['lines'] ?? []) as $l) {
                $free = ! empty($l['free']);
                $qty = (float) ($l['qty'] ?? 1);
                $amount = $free ? 0.0 : (($l['price'] ?? null) === null ? null : round((float) $l['price'] * $qty, 2));
                $costAmount = ($l['cost'] ?? null) === null ? null : round((float) $l['cost'] * $qty, 2);
                $amount === null ? $unpriced++ : $sub += $amount;
                if ($costAmount === null && ! $free) {
                    $uncosted++;
                } elseif ($costAmount !== null) {
                    $costSub += $costAmount;
                }
                $lines[] = $l + ['amount' => $amount, 'cost_amount' => $costAmount];
            }
            $sections[] = ['title' => (string) $s['title'], 'lines' => $lines, 'subtotal' => round($sub, 2), 'cost_subtotal' => round($costSub, 2)];
            $sum += $sub;
            $costSum += $costSub;
        }
        $subtotal = $lump ? (float) ($q->package_price ?? 0) : round($sum, 2);
        $discount = min($subtotal, max(0, (float) ($q->discount ?? 0)));
        $net = round($subtotal - $discount, 2);
        $vat = $q->add_vat ? round($net * 0.12, 2) : 0.0;

        return [
            'sections' => $sections, 'lump' => $lump, 'items_total' => round($sum, 2),
            'subtotal' => $subtotal, 'discount' => $discount, 'net' => $net, 'vat' => $vat, 'total' => round($net + $vat, 2),
            'unpriced' => $lump ? 0 : $unpriced, 'cost' => round($costSum, 2), 'uncosted' => $uncosted, 'margin' => round($net - $costSum, 2),
        ];
    }

    /** Short label of who is signed in to the admin (kept on the quotation). */
    public static function staffName(): string
    {
        $u = auth()->user();

        return mb_substr(trim((string) ($u->name ?? $u->email ?? 'Staff')), 0, 120);
    }
}
