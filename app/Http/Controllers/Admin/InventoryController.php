<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\InventorySync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin → Inventory sync: link the Google Sheet and see what the last sync changed. */
class InventoryController extends Controller
{
    public function index(): View
    {
        return view('admin.inventory', [
            'configured' => InventorySync::configured(),
            'last' => InventorySync::last(),
            'products' => Product::query()->orderBy('name')->get(['slug', 'name', 'brand', 'model']),
            'script' => session('inventory_script'),
            // Stock on hand of every sheet item, as of the last sync (staff only).
            'stock' => collect(\App\Support\StaffQuotes::productChoices())->filter(fn ($c) => $c['stock'] !== null)->sortBy(fn ($c) => mb_strtolower($c['name']))->values()->all(),
        ]);
    }

    /** Staff: stock on hand only (fast to open on a phone), optionally filtered: ?q=mcb 63a */
    public function stock(\Illuminate\Http\Request $request): View
    {
        $q = mb_strtolower(trim((string) $request->query('q', '')));
        $words = array_filter(preg_split('/\s+/', $q) ?: []);
        $stock = collect(\App\Support\StaffQuotes::productChoices())->filter(fn ($c) => $c['stock'] !== null)
            ->filter(function ($c) use ($words) {
                $t = mb_strtolower($c['name'].' '.$c['model']);
                foreach ($words as $w) {
                    if (! str_contains($t, $w)) {
                        return false;
                    }
                }

                return true;
            })->sortBy(fn ($c) => mb_strtolower($c['name']))->values()->all();

        return view('admin.inventory-stock', ['stock' => $stock, 'q' => $q, 'last' => InventorySync::last()]);
    }

    /** Owner: make a new secret and show the script once. */
    public function connect(): RedirectResponse
    {
        $script = InventorySync::script(InventorySync::newSecret());

        return redirect('/admin/inventory')->with('inventory_script', $script)->with('status', 'New sync link made. Copy the script below into your Google Sheet now: it is shown only once.');
    }

    public function disconnect(): RedirectResponse
    {
        InventorySync::forgetSecret();

        return redirect('/admin/inventory')->with('status', 'Sync link removed. The sheet can no longer change the website.');
    }

    /**
     * "Sync stock now": the staff member's browser reads the newest month tab of the Google Sheet with
     * their own Google sign-in and posts item names and on-hand quantities here (no prices).
     */
    public function syncNow(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $items = [];
        foreach (array_slice((array) $request->input('items', []), 0, 3000) as $it) {
            $name = is_array($it) ? trim(mb_substr((string) ($it['name'] ?? ''), 0, 200)) : '';
            $qty = is_array($it) ? ($it['qty'] ?? null) : null;
            if ($name !== '' && is_numeric($qty)) {
                $num = fn ($k) => is_numeric($v = str_replace([',', '₱', ' '], '', (string) ($it[$k] ?? ''))) ? (float) $v : null;
                $items[] = ['name' => $name, 'qty' => (float) $qty, 'unit' => mb_substr(trim((string) ($it['unit'] ?? '')), 0, 20), 'cost' => $num('cost'), 'selling' => $num('selling')];
            }
        }
        if (! $items) {
            return response()->json(['ok' => false, 'error' => 'No items with an on-hand quantity were found in the sheet.'], 422);
        }
        $report = InventorySync::apply($items, mb_substr((string) $request->input('sheet'), 0, 60));

        return response()->json(['ok' => true, 'report' => $report]);
    }

    /** Link a sheet item to a product ("-" = not sold on the website; empty = undo). */
    public function link(Request $request): RedirectResponse
    {
        $name = trim(mb_substr((string) $request->input('name'), 0, 200));
        $slug = (string) $request->input('slug');
        if ($name === '' || ($slug !== '' && $slug !== '-' && ! Product::query()->where('slug', $slug)->exists())) {
            return redirect('/admin/inventory')->with('status_error', 'Choose a product to link.');
        }
        InventorySync::link($name, $slug === '' ? null : $slug);

        return redirect('/admin/inventory')->with('status', $slug === '-' ? '“'.$name.'” will be ignored.' : '“'.$name.'” linked. It takes effect at the next sync.');
    }

    /** Unit Price (our cost) for a product that is not in the inventory sheet; kept in the database, not in the code. */
    public function manualCost(Request $request): RedirectResponse
    {
        $id = (string) $request->input('product_id');
        $p = Product::query()->whereKey($id)->first();
        if (! $p) {
            return redirect('/admin/inventory')->with('status_error', 'Choose a product.');
        }
        $cost = $request->filled('cost') ? (float) str_replace([',', '₱', ' '], '', (string) $request->input('cost')) : null;
        InventorySync::setManualCost($p->id, $cost);

        return redirect('/admin/inventory')->with('status', 'Unit Price saved for '.$p->name.'.');
    }
}
