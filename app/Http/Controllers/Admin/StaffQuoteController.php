<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberQuote;
use App\Models\Package;
use App\Models\StaffQuote;
use App\Support\Inquiries;
use App\Support\Quotations;
use App\Support\StaffQuotes;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin → Quotations: staff make, keep and print any kind of quotation in the standard template. */
class StaffQuoteController extends Controller
{
    public function index(Request $request): View
    {
        StaffQuotes::ensureTables();
        $search = trim(mb_substr((string) $request->query('q'), 0, 80));
        $quotes = StaffQuote::query()
            ->when($search !== '', fn ($w) => $w->where(fn ($x) => $x->where('number', 'like', "%{$search}%")->orWhere('client_name', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%")))
            ->orderByDesc('quote_date')->orderByDesc('id')->paginate(30)->withQueryString();

        return view('admin.quotations.index', [
            'quotes' => $quotes, 'search' => $search,
            'packages' => Package::query()->orderBy('package_type')->orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'slug', 'package_type', 'status']),
        ]);
    }

    /** A new, unsaved quotation: blank, from a package, or from a member's "Make a Quotation" list. */
    public function create(Request $request): View|RedirectResponse
    {
        StaffQuotes::ensureTables();
        $kind = array_key_exists((string) $request->query('kind'), StaffQuotes::KINDS) ? (string) $request->query('kind') : 'supply';
        $q = new StaffQuote(['kind' => $kind, 'title' => '', 'quote_date' => now('Asia/Manila')->startOfDay(), 'price_mode' => 'itemized', 'sections' => [['title' => 'Main Components', 'lines' => []]]]);

        if ($slug = (string) $request->query('package')) {
            $pkg = Package::query()->where('slug', $slug)->first();
            if (! $pkg) {
                return redirect('/admin/quotations')->with('status_error', 'That package was not found.');
            }
            $from = StaffQuotes::fromPackage($pkg);
            $q->fill(['kind' => $from['kind'], 'title' => $from['title'], 'reference' => $from['reference'], 'sections' => $from['sections'],
                'price_mode' => 'lump', 'package_price' => $from['package_price']]);
            $notes = StaffQuotes::defaultNotes($from['kind']);
            if ($exc = array_values(array_filter((array) $pkg->exclusions))) {
                $notes['not_included'] = implode("\n", $exc)."\nVAT (prices are VAT exclusive)";
            }
            if ($w = array_values(array_filter(array_map('trim', preg_split('/;\s*/', (string) $pkg->warranty_terms))))) {
                $notes['warranty'] = implode("\n", $w)."\nFREE technical support on settings and troubleshooting";
            }
            $q->notes = $notes + ['forecast' => ['on' => true]];
        } elseif ($ref = (string) $request->query('member_quote')) {
            Quotations::ensureTables();
            $id = (int) preg_replace('/\D/', '', $ref);
            $mq = $id ? MemberQuote::query()->find($id) : null;
            if (! $mq) {
                return redirect('/admin/quotations')->with('status_error', 'Member quotation '.$ref.' was not found.');
            }
            $sum = Quotations::lines($mq);
            $sections = [];
            foreach ($sum['lines'] as $l) {
                $sections[$l['category']][] = ['product_id' => null, 'desc' => $l['name'], 'note' => Quotations::brandModel($l), 'qty' => $l['qty'],
                    'unit' => ['piece' => 'pc', 'pieces' => 'pcs', 'metre' => 'm', 'metres' => 'm'][$l['unit']] ?? $l['unit'], 'price' => $l['price'], 'cost' => null];
            }
            $member = $mq->member;
            $q->fill(['kind' => 'supply', 'title' => $mq->title, 'client_name' => $member?->name, 'client_contact' => trim(implode(' · ', array_filter([$mq->phone, $member?->email]))),
                'client_location' => $mq->location, 'reference' => 'Member quotation '.$mq->reference(),
                'sections' => array_map(fn ($t, $lines) => ['title' => $t === Quotations::OWN_ITEMS ? 'Other items' : $t, 'lines' => $lines], array_keys($sections), $sections)]);
            $q->notes = StaffQuotes::defaultNotes('supply');
        } else {
            $q->notes = StaffQuotes::defaultNotes($kind) + ['forecast' => ['on' => true]];
        }

        return $this->editor($q);
    }

    public function store(Request $request): RedirectResponse
    {
        StaffQuotes::ensureTables();
        $q = new StaffQuote(['created_by' => StaffQuotes::staffName()]);
        $error = $this->fillFrom($q, $request);
        if ($error) {
            return back()->withInput()->with('status_error', $error);
        }
        $q->number = StaffQuotes::nextNumber($q->quote_date);
        $q->save();

        return redirect('/admin/quotations/'.$q->id)->with('status', 'Quotation '.$q->number.' saved.');
    }

    public function edit(int $id): View
    {
        StaffQuotes::ensureTables();

        return $this->editor(StaffQuote::query()->findOrFail($id));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        StaffQuotes::ensureTables();
        $q = StaffQuote::query()->findOrFail($id);
        $error = $this->fillFrom($q, $request);
        if ($error) {
            return back()->withInput()->with('status_error', $error);
        }
        $q->save();
        $then = $request->input('then');

        return redirect('/admin/quotations/'.$q->id.($then === 'print' ? '/print' : ($then === 'office' ? '/print?copy=office' : '')))
            ->with('status', 'Quotation '.$q->number.' saved.');
    }

    public function duplicate(int $id): RedirectResponse
    {
        StaffQuotes::ensureTables();
        $q = StaffQuote::query()->findOrFail($id)->replicate(['number', 'created_at', 'updated_at']);
        $q->quote_date = now('Asia/Manila')->startOfDay();
        $q->number = StaffQuotes::nextNumber($q->quote_date);
        $q->created_by = StaffQuotes::staffName();
        $q->updated_by = null;
        $q->save();

        return redirect('/admin/quotations/'.$q->id)->with('status', 'Copied as a new quotation, '.$q->number.', dated today. Change the client and items as needed.');
    }

    public function destroy(int $id): RedirectResponse
    {
        StaffQuotes::ensureTables();
        $q = StaffQuote::query()->findOrFail($id);
        $q->delete();

        return redirect('/admin/quotations')->with('status', 'Quotation '.$q->number.' deleted.');
    }

    public function print(Request $request, int $id): View
    {
        StaffQuotes::ensureTables();
        $q = StaffQuote::query()->findOrFail($id);

        return view('admin.quotations.print', [
            'q' => $q, 'sum' => $sum = StaffQuotes::totals($q), 'forecast' => StaffQuotes::forecast($q, $sum), 'office' => $request->query('copy') === 'office',
            'pay' => \App\Support\QuotationPayment::get(), 'notes' => (array) $q->notes + StaffQuotes::defaultNotes($q->kind),
        ]);
    }

    /** The Delivery Receipt (DR) for a quotation, in the quotation template (same items, prices and footer). ?date=YYYY-MM-DD sets the DR date (default today). */
    public function deliveryReceipt(Request $request, int $id): View
    {
        StaffQuotes::ensureTables();
        $q = StaffQuote::query()->findOrFail($id);
        $date = now('Asia/Manila')->startOfDay();
        $d = (string) $request->query('date', '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) {
            try {
                $date = \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $d, 'Asia/Manila')->startOfDay();
            } catch (\Throwable) {
            }
        }

        return view('admin.quotations.print', [
            'q' => $q, 'sum' => StaffQuotes::totals($q), 'forecast' => null, 'office' => false, 'dr' => $date,
            'pay' => \App\Support\QuotationPayment::get(), 'notes' => (array) $q->notes + StaffQuotes::defaultNotes($q->kind),
        ]);
    }

    /**
     * Staff only: the Office Copy of a complete package's quotation (Packages → "Office Copy"), built from the
     * package's own parts (and a customization, from the same query as the package page), with each website
     * product's inventory Unit Price (from the inventory sheet's last "Sync stock now"). Nothing is saved.
     */
    public function packageOffice(Request $request, string $slug): View
    {
        $pkg = \App\Support\PublicContent::package($slug) ?? abort(404);
        $cfg = (array) (config('package_quotations.'.$slug) ?? []);
        if (! $pkg->price_php) {
            abort(404);
        }
        $lines = \App\Support\PackageCustomizer::lines($pkg);
        $choice = $lines ? \App\Support\PackageCustomizer::choose($pkg, $lines, $request->query()) : ['lines' => [], 'added' => [], 'total' => (float) $pkg->price_php];
        $byIndex = [];
        foreach ($lines as $n => $line) {
            $byIndex[$line['index']] = $choice['lines'][$n];
        }
        $costs = (array) (\App\Support\InventorySync::prices()['products'] ?? []);
        $group = fn (string $l) => match (true) {
            (bool) preg_match('/inverter|solar panel|battery$|^battery/i', $l) => 'Main Components',
            (bool) preg_match('/rsd|rapid|breaker|surge|spd|mcb|mccb|transfer|ats|push button/i', $l) => 'Safety Devices',
            (bool) preg_match('/railing|l-foot|clamp|splice|mount/i', $l) => 'Mounting System (Jinlai)',
            (bool) preg_match('/cable|wire|mc4/i', $l) => 'Cables & Wires',
            default => 'Accessories',
        };
        $name = fn ($p) => trim(($p->brand && $p->brand !== 'Generic' && ! str_starts_with($p->name, $p->brand) ? $p->brand.' ' : '').$p->name.($p->model && ! str_contains($p->name, $p->model) ? ' ('.$p->model.')' : ''));
        $line = fn ($p, $note, $qty) => ['product_id' => $p->id, 'desc' => $name($p), 'note' => $note, 'qty' => $qty, 'unit' => $qty === 1 ? 'pc' : 'pcs', 'price' => (float) $p->price_php ?: null, 'cost' => $costs[$p->id]['cost'] ?? null, 'free' => false];
        $sections = [];
        foreach (array_values((array) $pkg->components) as $i => $c) {
            $label = (string) ($c['label'] ?? '');
            if (isset($byIndex[$i])) {
                $l = $byIndex[$i];
                if ($l['quantity'] > 0) {
                    $sections[$group($label)][] = $line($l['product'], $label, $l['quantity']);
                }
            } else {
                $qty = trim((string) ($c['quantity'] ?? ''));
                $isNum = (bool) preg_match('/^\d+$/', $qty);
                $sections[$group($label)][] = ['product_id' => null, 'desc' => $label, 'note' => (string) ($c['detail'] ?? ''), 'qty' => $isNum ? (int) $qty : 1, 'unit' => $isNum ? ((int) $qty === 1 ? 'pc' : 'pcs') : ($qty !== '' ? $qty : 'lot'), 'price' => null, 'cost' => null, 'free' => false];
            }
        }
        foreach ($choice['added'] as $a) {
            $sections['Added Parts'][] = $line($a['product'], 'added by the client', $a['quantity']);
        }
        $order = ['Main Components', 'Safety Devices', 'Mounting System (Jinlai)', 'Cables & Wires', 'Accessories', 'Added Parts'];
        $secs = [];
        foreach ($order as $t) {
            if (! empty($sections[$t])) {
                $secs[] = ['title' => $t, 'lines' => $sections[$t]];
            }
        }
        $today = \Illuminate\Support\Carbon::now('Asia/Manila');
        $q = new StaffQuote();
        $q->forceFill([
            'number' => 'JFL-Q-'.$today->format('Ymd').'-'.($cfg['number'] ?? '00').(! empty($choice['changed']) ? 'C' : ''),
            'kind' => $pkg->package_type === 'equipment_bundle' ? 'supply' : 'installed',
            'title' => (string) ($cfg['title'] ?? $pkg->name), 'client_name' => '', 'client_contact' => '', 'client_location' => '',
            'reference' => 'Website package: '.$pkg->name.(! empty($choice['changed']) ? ' (customized)' : ''),
            'quote_date' => $today, 'price_mode' => 'lump', 'package_price' => (float) $choice['total'], 'discount' => 0, 'add_vat' => false,
            'sections' => $secs, 'notes' => StaffQuotes::defaultNotes('installed') + ['forecast' => ['on' => false]],
        ]);
        $sum = StaffQuotes::totals($q);

        return view('admin.quotations.print', [
            'q' => $q, 'sum' => $sum, 'forecast' => null, 'office' => true, 'standalone' => '/packages/'.$pkg->slug,
            'pay' => \App\Support\QuotationPayment::get(), 'notes' => (array) $q->notes,
        ]);
    }

    /** Admin → Price list: every product on the website, by category, in the quotation template. ?refresh=1 rebuilds this week's edition now. */
    public function priceList(Request $request): View
    {
        return view('admin.price-list', self::priceListData($request->boolean('refresh')));
    }

    /**
     * The price list is a weekly edition: built from the website products on Sunday (end of the week, Manila time)
     * and kept as it is until the next Sunday, so a price changed mid-week shows in the next edition.
     * Also used for members in Account → Price list.
     */
    public static function priceListData(bool $rebuild = false): array
    {
        $now = \Illuminate\Support\Carbon::now('Asia/Manila');
        $sunday = $now->copy()->startOfDay();
        if (! $sunday->isSunday()) {
            $sunday = $sunday->previous(\Illuminate\Support\Carbon::SUNDAY);
        }
        $file = storage_path('app/price-list.json');
        $saved = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        if ($rebuild || ! is_array($saved) || ($saved['week'] ?? '') !== $sunday->toDateString()) {
            $snap = \App\Support\PublicContent::snapshot();
            $sections = [];
            foreach ($snap['categories'] as $c) {
                $items = [];
                foreach ($snap['products']->where('category_id', $c->id) as $p) {
                    $price = $p->price();
                    $items[] = [
                        'name' => trim(($p->brand && strcasecmp($p->brand, 'Generic') !== 0 ? $p->brand.' ' : '').$p->name),
                        'model' => (string) $p->model, 'availability' => (string) $p->availability,
                        'price' => $price['hasAmount'] ? $price['headline'] : null,
                    ];
                }
                if ($items) {
                    $sections[] = ['title' => $c->name, 'items' => $items];
                }
            }
            $saved = ['week' => $sunday->toDateString(), 'built_at' => $now->toDateTimeString(), 'sections' => $sections];
            @file_put_contents($file, json_encode($saved, JSON_UNESCAPED_UNICODE));
        }

        return [
            'sections' => $saved['sections'], 'pay' => \App\Support\QuotationPayment::get(),
            'date' => \Illuminate\Support\Carbon::parse($saved['week'], 'Asia/Manila'),
            'nextUpdate' => \Illuminate\Support\Carbon::parse($saved['week'], 'Asia/Manila')->addWeek(),
            'builtAt' => \Illuminate\Support\Carbon::parse($saved['built_at'], 'Asia/Manila'),
        ];
    }

    /** The "Production Forecast & Financial Analysis" settings posted by the editor (empty = read from the items / defaults). */
    private function forecastFrom(Request $request): array
    {
        $n = fn ($k, $min, $max) => is_numeric($request->input('fc_'.$k)) ? max($min, min($max, round((float) $request->input('fc_'.$k), 4))) : null;

        return [
            'on' => $request->boolean('fc_on'),
            'kwp' => $n('kwp', 0, 100000), 'panels' => $n('panels', 0, 100000), 'panel_area' => $n('panel_area', 0, 20),
            'yield' => $n('yield', 0, 3000), 'rate' => $n('rate', 0, 1000), 'rate_note' => Inquiries::clean($request->input('fc_rate_note'), 160) ?: null,
            'ef' => $n('ef', 0, 5), 'deg1' => $n('deg1', 0, 10), 'deg' => $n('deg', 0, 5), 'years' => $n('years', 1, 30), 'use' => $n('use', 0, 1000000),
        ];
    }

    private function editor(StaffQuote $q): View
    {
        return view('admin.quotations.edit', [
            'q' => $q, 'notes' => (array) $q->notes + StaffQuotes::defaultNotes($q->kind ?: 'supply'), 'fc' => StaffQuotes::forecastSettings($q),
            'products' => StaffQuotes::productChoices(), 'pricesAt' => StaffQuotes::pricesAt(), 'autofill' => ! $q->exists, 'defaults' => array_map([StaffQuotes::class, 'defaultNotes'], array_combine(array_keys(StaffQuotes::KINDS), array_keys(StaffQuotes::KINDS))),
        ]);
    }

    /** Copies the editor's fields onto the quotation; returns a message when something must be fixed. */
    private function fillFrom(StaffQuote $q, Request $request): ?string
    {
        $c = fn ($k, $max, $multi = false) => Inquiries::clean($request->input($k), $max, $multi);
        $money = fn ($k) => is_numeric($request->input($k)) && (float) $request->input($k) >= 0 ? round(min(1e10, (float) $request->input($k)), 2) : null;
        $kind = array_key_exists((string) $request->input('kind'), StaffQuotes::KINDS) ? (string) $request->input('kind') : 'supply';
        $date = \DateTime::createFromFormat('!Y-m-d', (string) $request->input('quote_date'));
        $sections = StaffQuotes::cleanSections((string) $request->input('sections_json'));
        $q->fill([
            'kind' => $kind,
            'title' => $c('title', 200),
            'client_name' => $c('client_name', 160) ?: null,
            'client_contact' => $c('client_contact', 200) ?: null,
            'client_location' => $c('client_location', 200) ?: null,
            'reference' => $c('reference', 300) ?: null,
            'quote_date' => $date ?: now('Asia/Manila')->startOfDay(),
            'sections' => $sections,
            'price_mode' => $request->input('price_mode') === 'lump' ? 'lump' : 'itemized',
            'package_price' => $money('package_price'),
            'discount' => $money('discount') ?: null,
            'add_vat' => $request->boolean('add_vat'),
            'notes' => [
                'not_included' => $c('not_included', 2000, true),
                'warranty' => $c('warranty', 2000, true),
                'availability_title' => $c('availability_title', 60) ?: StaffQuotes::defaultNotes($kind)['availability_title'],
                'availability' => $c('availability', 1500, true),
                'payment' => $c('payment', 600, true),
                'remarks' => $c('remarks', 2000, true),
                'paid' => $c('paid', 600, true),   // payment received: shown on the Delivery Receipt as PAID IN FULL
                'forecast' => $this->forecastFrom($request),
            ],
            'updated_by' => StaffQuotes::staffName(),
        ]);
        if ($q->title === '') {
            return 'Enter the subject of the quotation (for example “12kW Hybrid PV System (Supply Only)”).';
        }
        if (! $sections || ! array_sum(array_map(fn ($s) => count($s['lines']), $sections))) {
            return 'Add at least one item.';
        }
        if ($q->price_mode === 'lump' && ! $q->package_price) {
            return 'Enter the package price, or choose “Price each item”.';
        }

        return null;
    }
}
