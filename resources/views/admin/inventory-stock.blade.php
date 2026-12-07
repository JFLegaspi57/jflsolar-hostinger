{{-- Admin → Inventory → Stock on hand: every inventory sheet item with its on-hand quantity (staff only). ?q= filters by words. --}}
<x-admin.layout title="Stock on hand">
    <p class="mb-2"><a class="underline" href="/admin/inventory">← Inventory sync</a></p>
    <h1 class="text-2xl font-bold text-steel-950">Stock on hand</h1>
    <p class="mt-1 text-sm text-steel-600">On-hand quantity and selling price of every item in the inventory sheet, as of the last sync{{ ! empty($last['at']) ? ' ('.\Illuminate\Support\Carbon::parse($last['at'])->timezone('Asia/Manila')->format('j M Y, g:i A').')' : '' }}.</p>
    <form method="get" action="/admin/inventory/stock" class="mt-3" style="display:flex;flex-wrap:wrap;gap:.5rem;align-items:flex-end">
        <label style="flex:1 1 16rem"><span class="block text-sm font-semibold text-steel-900">Search</span>
            <input type="search" name="q" value="{{ $q }}" autocomplete="off" placeholder="e.g. MCB 63A, SPD, ATS 125A" class="mt-1 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 py-2 text-base text-steel-950"></label>
        <button type="submit" class="{{ \App\Support\Ui::button('secondary') }}">Search</button>
    </form>
    <p class="mt-3 text-sm text-steel-600">{{ count($stock) }} item(s)</p>
    <ul class="mt-2" style="border:1px solid #e2e8f0;border-radius:var(--radius-panel);background:#fff">
        @forelse ($stock as $it)
            <li style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:.25rem 1rem;padding:.55rem .8rem;border-top:1px solid #eef2f6">
                <span class="text-steel-900" style="flex:1 1 16rem;overflow-wrap:anywhere">{{ $it['name'] }}</span>
                <span style="white-space:nowrap"><b style="color:{{ $it['stock'] > 0 ? '#166534' : '#b42318' }}">{{ rtrim(rtrim(number_format((float) $it['stock'], 2, '.', ''), '0'), '.') }} on hand</b>@if ($it['price']) <span class="text-steel-600"> · ₱{{ number_format((float) $it['price'], 2) }}</span>@endif</span>
            </li>
        @empty
            <li style="padding:.8rem" class="text-steel-600">No item matches.</li>
        @endforelse
    </ul>
</x-admin.layout>
