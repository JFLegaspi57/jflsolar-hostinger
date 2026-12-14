@php
    use App\Support\Pricing;
    $o = $order;
    $btn = 'inline-flex min-h-11 items-center rounded-[var(--radius-control)] px-4 text-sm font-semibold';
    $digits = preg_replace('/[^0-9+]/', '', $o->customer_phone);
    $payAtCounter = $o->payment_mode === 'in_person' && ! $o->paid_at && in_array($o->status, ['reserved', 'ready'], true);
    $actions = [
        'reserved' => ['ready' => 'Mark ready for pickup'],
        'paid' => ['ready' => 'Mark ready for pickup', 'completed' => 'Mark picked up'],
        'ready' => $payAtCounter ? ['reserved' => 'Back to “to prepare”'] : ['completed' => 'Mark picked up', 'paid' => 'Back to “to prepare”'],
        'completed' => ['ready' => 'Undo pickup'],
        'pending_payment' => [],
        'cancelled' => [],
    ][$o->status] ?? [];
@endphp
<x-admin.layout :title="'Order '.$o->reference">
    <x-admin.page-title :title="'Order '.$o->reference" back="/admin/orders" back-label="All orders" :intro="'Placed '.$o->created_at->timezone('Asia/Manila')->format('j F Y, g:i A').' · '.$o->statusLabel()" />

    @if ($o->status === 'cancelled' && $o->paid_at)
        <p class="mb-4 rounded-[var(--radius-panel)] border border-[#f3c3be] bg-danger-50 p-4 font-semibold text-danger-700">Paid after it was cancelled. Refund the customer in the PayMongo dashboard, or contact them to reinstate the order. See staff notes.</p>
    @endif
    @if ($o->status === 'pending_payment')
        <p class="mb-4 rounded-[var(--radius-panel)] border border-[#f0d39a] bg-warn-50 p-4 font-semibold text-warn-800">Not paid. PayMongo has not confirmed a payment for this order — do not release the items.</p>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
        <div class="space-y-6">
            <section aria-label="Customer" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6">
                <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-[max-content_1fr]">
                    <dt class="font-semibold">Customer</dt><dd>{{ $o->customer_name }}</dd>
                    <dt class="font-semibold">Phone</dt><dd><a href="tel:{{ $digits }}" class="underline tabular">{{ $o->customer_phone }}</a></dd>
                    <dt class="font-semibold">Email</dt><dd><a href="mailto:{{ $o->customer_email }}" class="underline break-all">{{ $o->customer_email }}</a></dd>
                    <dt class="font-semibold">Pickup at</dt><dd>{{ \App\Support\Shop::LOCATION_NAMES[$o->pickup_location] ?? 'Office' }}</dd>
                    <dt class="font-semibold">Payment</dt>
                    <dd>
                        @if ($o->paid_at)
                            Paid {{ Pricing::formatPhp($o->amount_paid_php ?? $o->total_php) }}{{ $o->payment_method ? ' by '.\App\Support\Shop::methodName($o->payment_method) : '' }} on {{ $o->paid_at->timezone('Asia/Manila')->format('j M Y, g:i A') }}
                            @if ($o->paymongo_payment_id)<br><span class="font-mono text-sm text-steel-600">PayMongo {{ $o->paymongo_payment_id }}</span>@endif
                        @elseif ($o->payment_mode === 'in_person')
                            Pays {{ Pricing::formatPhp($o->total_php) }}{{ $o->payment_preference ? ' by '.\App\Support\Shop::choiceLabel($o->payment_preference) : '' }} — not paid yet
                            @if (in_array($o->payment_preference, ['gcash', 'bank_transfer'], true))<br><span class="text-sm text-steel-600">Send the customer your {{ $o->payment_preference === 'gcash' ? 'GCash number' : 'bank details' }} when you confirm the order.</span>@endif
                        @else
                            Not paid
                        @endif
                    </dd>
                    <dt class="font-semibold">Email alert</dt><dd>{{ $o->emailed_at ? 'Sent '.$o->emailed_at->timezone('Asia/Manila')->format('j M Y, g:i A') : 'Not sent' }}</dd>
                </dl>
                @if ($o->customer_notes)
                    <h2 class="mt-6 text-lg font-bold text-steel-950">Customer notes</h2>
                    <p class="mt-2 whitespace-pre-line text-steel-800">{{ $o->customer_notes }}</p>
                @endif
            </section>

            <section aria-labelledby="items-h" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6">
                <h2 id="items-h" class="text-lg font-bold text-steel-950">Items</h2>
                <table class="mt-3 w-full text-left text-sm">
                    <thead class="border-b border-steel-300 text-steel-700"><tr><th class="py-2 pr-4">Item</th><th class="py-2 pr-4 text-right">Qty</th><th class="py-2 pr-4 text-right">Price</th><th class="py-2 text-right">Total</th></tr></thead>
                    <tbody class="divide-y divide-steel-200">
                        @foreach ($o->items as $i)
                            <tr>
                                <td class="py-2 pr-4"><span class="font-semibold">{{ $i->name }}</span>@if ($i->brand || $i->model)<br><span class="text-steel-600">{{ trim($i->brand.' '.$i->model) }}</span>@endif</td>
                                <td class="py-2 pr-4 text-right tabular">{{ $i->quantity }} {{ $i->unitLabel() }}</td>
                                <td class="py-2 pr-4 text-right tabular">{{ Pricing::formatPhp($i->unit_price_php) }}</td>
                                <td class="py-2 text-right tabular">{{ Pricing::formatPhp($i->line_total_php) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="border-t border-steel-300 font-bold"><td colspan="3" class="py-2 pr-4 text-right">Total</td><td class="py-2 text-right tabular">{{ Pricing::formatPhp($o->total_php) }}</td></tr></tfoot>
                </table>
            </section>
        </div>

        <aside class="space-y-4">
            @php($oq = \Illuminate\Support\Facades\Schema::hasTable('staff_quotes') ? \App\Models\StaffQuote::query()->where('reference', 'Website order '.$o->reference)->latest('id')->first() : null)
            <div class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                <h2 class="font-bold text-steel-950">Quotation</h2>
                @if ($oq)
                    <p class="mt-1 text-sm text-steel-700">{{ $oq->number }} was made from this order.</p>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="/admin/quotations/{{ $oq->id }}/print" target="_blank" rel="noopener" class="{{ $btn }} bg-steel-900 text-white hover:bg-steel-800">Open quotation</a>
                        <a href="/admin/quotations/{{ $oq->id }}" target="_blank" rel="noopener" class="{{ $btn }} border border-steel-300 bg-white text-steel-900 hover:border-steel-900">Edit</a>
                    </div>
                @else
                    <p class="mt-1 text-sm text-steel-700">Turns this order into a quotation in the standard template (same items and prices, the customer's name and contact), ready to download as a PDF for the sales staff. It opens in a new tab.</p>
                    <form method="post" action="/admin/quotations/from-order/{{ $o->id }}" target="_blank" class="mt-3" onsubmit="setTimeout(function () { location.reload(); }, 1500)">@csrf
                        <button type="submit" class="{{ $btn }} bg-steel-900 text-white hover:bg-steel-800">Make quotation</button>
                    </form>
                @endif
            </div>
            <div class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                <h2 class="font-bold text-steel-950">Status</h2>
                <p class="mt-1 text-steel-800">{{ $o->statusLabel() }}</p>
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($actions as $status => $label)
                        <form method="post" action="/admin/orders/{{ $o->id }}">@csrf<input type="hidden" name="status" value="{{ $status }}"><input type="hidden" name="lock_version" value="{{ $o->lock_version }}">
                            <button type="submit" class="{{ $btn }} {{ $loop->first ? 'bg-steel-900 text-white hover:bg-steel-800' : 'border border-steel-300 bg-white text-steel-900 hover:border-steel-900' }}">{{ $label }}</button>
                        </form>
                    @endforeach
                </div>
                @if ($payAtCounter)
                    <form method="post" action="/admin/orders/{{ $o->id }}" class="mt-4 space-y-2 border-t border-steel-200 pt-4">
                        @csrf
                        <input type="hidden" name="lock_version" value="{{ $o->lock_version }}">
                        <label for="counter-method" class="block font-semibold text-steel-950">Customer paid {{ Pricing::formatPhp($o->total_php) }} by</label>
                        <select id="counter-method" name="counter_method" required class="min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3">
                            <option value="">Choose…</option>
                            @foreach (\App\Support\Shop::COUNTER_METHODS as $key => $label)<option value="{{ $key }}" @selected($o->payment_preference === $key)>{{ $label }}</option>@endforeach
                        </select>
                        <div class="flex flex-wrap gap-2">
                            <button type="submit" name="status" value="completed" class="{{ $btn }} bg-steel-900 text-white hover:bg-steel-800">Paid &amp; picked up</button>
                            @if ($o->status === 'reserved')<button type="submit" name="status" value="paid" class="{{ $btn }} border border-steel-300 bg-white text-steel-900 hover:border-steel-900">Paid, not picked up yet</button>@endif
                        </div>
                    </form>
                @endif
                @if (in_array($o->status, ['reserved', 'paid', 'ready', 'pending_payment'], true))
                    <form method="post" action="/admin/orders/{{ $o->id }}" class="mt-3">@csrf<input type="hidden" name="status" value="cancelled"><input type="hidden" name="lock_version" value="{{ $o->lock_version }}">
                        <button type="submit" class="{{ $btn }} border border-danger-700 bg-white text-danger-700 hover:bg-danger-50">Cancel order</button>
                    </form>
                    @if ($o->paid_at)
                        <p class="mt-2 text-sm text-steel-600">Cancelling here does not refund the customer. {{ $o->payment_mode === 'online' ? 'Issue any refund in the PayMongo dashboard.' : 'Return the payment to the customer yourself.' }}</p>
                    @endif
                @endif
            </div>
            <form method="post" action="/admin/orders/{{ $o->id }}" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                @csrf
                <input type="hidden" name="lock_version" value="{{ $o->lock_version }}">
                <label for="notes" class="font-bold text-steel-950">Staff notes</label>
                <p id="notes-hint" class="text-sm text-steel-600">For your team only — e.g. pickup date agreed with the customer.</p>
                <textarea id="notes" name="staff_notes" rows="5" maxlength="4000" aria-describedby="notes-hint" class="mt-2 w-full rounded-[var(--radius-control)] border border-steel-500 px-3 py-2">{{ old('staff_notes', $o->staff_notes) }}</textarea>
                <button type="submit" class="{{ $btn }} mt-2 border border-steel-300 bg-white text-steel-900 hover:border-steel-900">Save notes</button>
            </form>
            @if (in_array($o->status, \App\Http\Controllers\Admin\OrderController::DELETABLE, true))
                <x-admin.confirm :action="'/admin/orders/'.$o->id.'/delete'" :title="'Delete order '.$o->reference.'?'" confirm-label="Delete permanently" label="Delete order">
                    <p>The order from {{ $o->customer_name }} is removed for good, with its items and customer details. Paid orders lose their payment record too, so keep any records you need for your accounts first. This can’t be undone.</p>
                </x-admin.confirm>
            @endif
        </aside>
    </div>
</x-admin.layout>
