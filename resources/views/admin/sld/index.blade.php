@php use App\Support\SldRequests; @endphp
<x-admin.layout title="Plan requests">
    <x-admin.page-title title="Plan requests" intro="Requests from the SLD & Block Diagram page: the member's answers, photos, payment reference and the PV-1 to PV-3 sheets drawn from the answers. Check the payment, draw the plans, then mark them as sent." />
    <x-admin.flash class="mb-6" />
    @if ($requests->isEmpty())
        <p class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 text-steel-700">No plan requests yet.</p>
    @else
        <ul class="divide-y divide-steel-200 rounded-[var(--radius-panel)] border border-steel-200 bg-white">
            @foreach ($requests as $r)
                <li>
                    <a href="/admin/plan-requests/{{ $r->id }}" class="flex flex-wrap items-center justify-between gap-3 p-4 hover:bg-steel-50">
                        <span class="min-w-0">
                            <span class="block font-bold text-steel-950">{{ SldRequests::reference($r) }} · {{ $r->owner }}</span>
                            <span class="block text-sm text-steel-700">{{ $r->location }} · {{ $r->system }}</span>
                            <span class="block text-sm text-steel-600">{{ $r->plan_type === 'jfl' ? 'Free with JFL Solar materials · order/quotation no. '.$r->pay_ref.' · check the purchase' : ($r->plan_type === 'sealed' ? 'Signed and sealed (price on request)' : \App\Support\SldRequests::peso(\App\Support\SldRequests::priceOf($r)).' plan set · '.$r->pay_method.' ref. '.$r->pay_ref) }} · {{ \Illuminate\Support\Carbon::parse($r->created_at)->timezone('Asia/Manila')->format('j M Y, g:i A') }}</span>
                        </span>
                        <span class="rounded-full border border-steel-300 px-3 py-1 text-sm font-semibold {{ $r->status === 'new' ? 'bg-steel-900 text-white' : 'text-steel-800' }}">{{ SldRequests::STATUSES[$r->status] ?? $r->status }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</x-admin.layout>
