@php
    use App\Support\StaffQuotes;
    $in = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base text-steel-950';
    $btn = 'inline-flex min-h-11 items-center justify-center rounded-[var(--radius-control)] bg-steel-900 px-4 font-semibold text-white hover:bg-steel-800';
    $money = fn ($v) => '₱'.number_format((float) $v, 2);
    $kindShort = ['supply' => 'Supply only', 'installed' => 'Installed system', 'service' => 'Services'];
@endphp
<x-admin.layout title="Quotations">
    <style>
        .sq-start { display: grid; gap: 1rem; grid-template-columns: repeat(auto-fit, minmax(16rem, 1fr)); }
        .sq-start form { display: flex; flex-direction: column; gap: .6rem; background: #fff; border: 1px solid #dfe3e8; border-radius: var(--radius-panel); padding: 1rem 1.1rem; }
        .sq-start h3 { font-weight: 700; color: #0f172a; }
        .sq-start p { font-size: .875rem; color: #4b5563; }
        .sq-start button { margin-top: auto; }
        .sq-list { width: 100%; border-collapse: collapse; background: #fff; }
        .sq-list th { text-align: left; font-size: .8rem; text-transform: uppercase; letter-spacing: .04em; color: #4b5563; padding: .6rem .75rem; border-bottom: 2px solid #cbd5e1; }
        .sq-list td { padding: .65rem .75rem; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        .sq-list .r { text-align: right; white-space: nowrap; }
        .sq-act { white-space: nowrap; } .sq-act > * { vertical-align: middle; } .sq-act > a { margin-right: .75rem; }
        @media (max-width: 760px) {
            .sq-list thead { display: none; }
            .sq-list tr { display: block; border-bottom: 1px solid #d1d5db; padding: .5rem 0; }
            .sq-list td { display: block; border: 0; padding: .15rem .75rem; }
            .sq-list .r { text-align: left; }
            .sq-act { display: flex !important; flex-wrap: wrap; align-items: center; gap: .5rem; padding-top: .5rem !important; }
        }
    </style>
    <x-admin.page-title title="Quotations" intro="Make any kind of quotation in the standard JFL Solar template: supply only, installed PV systems or services. Each quotation keeps its number (JFL-Q-YYYYMMDD-NN) and can be printed or saved as a PDF for the client, plus an Office Copy with the inventory Unit Prices." />
    <p class="mb-6"><a href="/admin/price-list" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] border border-steel-400 bg-white px-4 font-semibold text-steel-900 hover:border-steel-900">Price list of all website products (PDF)</a></p>

    <h2 class="mb-3 text-xl font-bold text-steel-950">New quotation</h2>
    <div class="sq-start mb-8">
        <form method="get" action="/admin/quotations/new">
            <h3>Start blank</h3>
            <label class="grid gap-1 text-sm font-semibold text-steel-900">Kind of quotation
                <select name="kind" class="{{ $in }}">@foreach (StaffQuotes::KINDS as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select>
            </label>
            <button type="submit" class="{{ $btn }}">Start</button>
        </form>
        <form method="get" action="/admin/quotations/new">
            <h3>From a package</h3>
            <p>Copies the package's items, price, exclusions and warranty.</p>
            <label class="grid gap-1 text-sm font-semibold text-steel-900">Package
                <select name="package" required class="{{ $in }}">
                    <option value="">Choose a package…</option>
                    @foreach ($packages->groupBy('package_type') as $type => $list)
                        <optgroup label="{{ $type === 'installed_system' ? 'Complete packages (installed)' : 'Equipment bundles (Duo/Trio)' }}">
                            @foreach ($list as $p)<option value="{{ $p->slug }}">{{ $p->name }}{{ $p->status !== 'published' ? ' (not published)' : '' }}</option>@endforeach
                        </optgroup>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="{{ $btn }}">Start from package</button>
        </form>
        <form method="get" action="/admin/quotations/new">
            <h3>From a member's quotation</h3>
            <p>Copies a member's “Make a Quotation” list (from Inquiries), with the client details.</p>
            <label class="grid gap-1 text-sm font-semibold text-steel-900">Member quotation number
                <input name="member_quote" required placeholder="Q-00103" maxlength="20" class="{{ $in }}">
            </label>
            <button type="submit" class="{{ $btn }}">Start from member quotation</button>
        </form>
    </div>

    <div id="saved" class="mb-3 flex flex-wrap items-end justify-between gap-3" style="scroll-margin-top: 1rem">
        <h2 class="text-xl font-bold text-steel-950">Saved quotations</h2>
        <form method="get" action="/admin/quotations" class="flex flex-wrap items-end gap-2" role="search">
            <label class="grid gap-1 text-sm font-semibold text-steel-900">Search number, client or subject
                <input type="search" name="q" value="{{ $search }}" maxlength="80" class="{{ $in }}" style="width:18rem;max-width:100%">
            </label>
            <button type="submit" class="{{ $btn }}">Search</button>
            @if ($search !== '')<a href="/admin/quotations" class="inline-flex min-h-11 items-center px-2 font-semibold text-steel-800 underline">Clear</a>@endif
        </form>
    </div>
    @if (session('quote_deleted'))
        <p role="status" class="mb-3 rounded-[var(--radius-control)] border border-[#b7e2c6] bg-ok-50 px-4 py-3 font-semibold text-ok-700">{{ session('quote_deleted') }}</p>
    @endif
    @if ($quotes->isEmpty())
        <p class="rounded-[var(--radius-panel)] border border-dashed border-steel-300 bg-white p-8 text-center text-steel-700">{{ $search !== '' ? 'No quotation matches “'.$search.'”.' : 'No quotations yet. Start one above.' }}</p>
    @else
        <div class="overflow-hidden rounded-[var(--radius-panel)] border border-steel-200">
            <table class="sq-list">
                <thead><tr><th>Quotation No.</th><th>Date</th><th>Client</th><th>Subject</th><th class="r">Total</th><th>Made by</th><th><span class="sr-only">Actions</span></th></tr></thead>
                <tbody>
                    @foreach ($quotes as $q)
                        @php $t = StaffQuotes::totals($q); @endphp
                        <tr>
                            <td style="white-space:nowrap"><a href="/admin/quotations/{{ $q->id }}" class="font-semibold text-steel-950 underline">{{ $q->number }}</a></td>
                            <td class="whitespace-nowrap">{{ $q->quote_date->format('m/d/Y') }}</td>
                            <td>{{ $q->client_name ?: '—' }}</td>
                            <td title="{{ $q->title }}"><span style="display:block;max-width:14rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ trim(preg_replace('/\s*\((Supply|Materials)[^)]*\)\s*$/i', '', $q->title)) }}</span><span class="text-sm text-steel-600">{{ $kindShort[$q->kind] ?? $q->kind }}</span></td>
                            <td class="r font-semibold">{{ $money($t['total']) }}</td>
                            <td class="text-sm text-steel-700">{{ $q->created_by }}@if ($q->updated_by && $q->updated_by !== $q->created_by)<br>edited by {{ $q->updated_by }}@endif</td>
                            <td class="sq-act">
                                <a href="/admin/quotations/{{ $q->id }}/print" target="_blank" rel="noopener" class="font-semibold text-steel-900 underline">Open quotation</a>
                                <x-admin.confirm :action="'/admin/quotations/'.$q->id.'/delete'" label="Delete" :sr-label="$q->number" :title="'Delete quotation '.$q->number.'?'" confirm-label="Delete permanently" :fields="['back' => request()->getRequestUri()]" class="!min-h-9 !px-3">
                                    <p>{{ $q->client_name ?: 'No client' }} · {{ $q->title }} · {{ $money($t['total']) }}</p>
                                    <p class="mt-2">The quotation is removed for good. PDFs already sent to the client are not affected. This can’t be undone.</p>
                                </x-admin.confirm>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $quotes->links() }}</div>
    @endif
</x-admin.layout>
