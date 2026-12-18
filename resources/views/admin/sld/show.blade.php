@php
    use App\Support\SldRequests;
    $labels = ['owner' => "Owner's full name", 'contact' => 'Mobile', 'email' => 'Email', 'address' => 'Site address', 'location' => 'City / province', 'pin' => 'Location pin', 'type' => 'System type',
        'panelModel' => 'Solar panel', 'panelWatts' => 'Watts per panel', 'panelVoc' => 'Voc', 'panelVmp' => 'Vmp', 'panelImp' => 'Imp', 'panelIsc' => 'Isc', 'panelTcVoc' => 'Temp. coeff. Voc', 'strings' => 'Strings', 'perString' => 'Panels per string',
        'inverterModel' => 'Inverter', 'inverterKw' => 'Inverter kW', 'mppt' => 'MPPTs', 'phase' => 'Phase', 'inverterMaxV' => 'Max DC input voltage',
        'batteryModel' => 'Battery', 'batteries' => 'Batteries', 'batteryKwh' => 'kWh each', 'batteryVoltage' => 'Battery voltage',
        'rsd' => 'RSD', 'ats' => 'ATS', 'atsRating' => 'ATS rating', 'atsGrade' => 'ATS grade', 'netMetering' => 'Net metering', 'generator' => 'Generator', 'genKva' => 'Generator kVA', 'genModel' => 'Generator model',
        'dcMcb' => 'DC MCB', 'dcSpd' => 'DC SPD', 'batMccb' => 'Battery MCCB', 'acSpd' => 'AC SPD', 'gridMcb' => 'Grid MCB', 'backupMcb' => 'Back-up MCB',
        'meterNo' => 'kWh meter no.', 'mainBreaker' => 'Main breaker', 'roof' => 'Roof', 'runRoof' => 'Cable run, panels to inverter (m)', 'runPanel' => 'Cable run, inverter to main panel (m)', 'loads' => 'Loads',
        'coName' => 'Company on the plans', 'coAddress' => 'Company address', 'coDesigner' => 'Designed & created by'];
    $show = fn ($v) => is_bool($v) ? ($v ? 'Yes' : 'No') : (is_array($v) ? implode(' + ', $v) : (string) $v);
    $input = 'min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base';
@endphp
<x-admin.layout :title="SldRequests::reference($r)">
    <x-admin.page-title :title="SldRequests::reference($r).' · '.$r->owner" :intro="($r->plan_type === 'jfl' ? 'Free with JFL Solar materials · order/quotation no. '.$r->pay_ref.'. Check the purchase before drawing.' : ($r->plan_type === 'sealed' ? 'Signed and sealed plans, price on request: call the client to agree the price.' : \App\Support\SldRequests::peso(\App\Support\SldRequests::priceOf($r)).' plan set · paid by '.$r->pay_method.', reference '.$r->pay_ref.'. Check the payment before drawing.'))" />
    <x-admin.flash class="mb-6" />
    <p class="mb-6"><a href="/admin/plan-requests" class="font-semibold text-steel-900 underline">← All plan requests</a></p>
    <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(0,22rem)]">
        <section class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
            <h2 class="text-lg font-bold text-steel-950">Answers</h2>
            <dl class="mt-3 divide-y divide-steel-100">
                @foreach ($labels as $k => $label)
                    @if (array_key_exists($k, $data) && $show($data[$k]) !== '')
                        <div class="grid gap-1 py-2 sm:grid-cols-[14rem_minmax(0,1fr)]"><dt class="font-semibold text-steel-800">{{ $label }}</dt><dd class="break-words whitespace-pre-line text-steel-950">{{ $show($data[$k]) }}</dd></div>
                    @endif
                @endforeach
            </dl>
            @if ($summary)
                <h2 class="mt-6 text-lg font-bold text-steel-950">System summary</h2>
                <dl class="mt-3 divide-y divide-steel-100">
                    @foreach ($summary as $row)
                        <div class="grid gap-1 py-2 sm:grid-cols-[14rem_minmax(0,1fr)]"><dt class="font-semibold text-steel-800">{{ $row[0] ?? '' }}</dt><dd class="text-steel-950">{{ $row[1] ?? '' }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </section>
        <div class="space-y-6">
            <section class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                <h2 class="text-lg font-bold text-steel-950">Files</h2>
                <p class="mt-1 text-sm text-steel-600">PV-1 to PV-3 are the sheets drawn from the answers (SVG, open in a browser or Inkscape).</p>
                <ul class="mt-3 grid gap-1">
                    @forelse ($files as $f)
                        <li><a href="/admin/plan-requests/{{ $r->id }}/file/{{ $f }}" class="font-semibold break-all text-steel-900 underline">{{ $f }}</a></li>
                    @empty
                        <li class="text-steel-700">No files.</li>
                    @endforelse
                </ul>
            </section>
            <form method="post" action="/admin/plan-requests/{{ $r->id }}" class="space-y-3 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                @csrf
                <label class="grid gap-1 font-semibold text-steel-900">Status
                    <select name="status" class="{{ $input }}">
                        @foreach (SldRequests::STATUSES as $k => $label)<option value="{{ $k }}" @selected($r->status === $k)>{{ $label }}</option>@endforeach
                    </select>
                </label>
                <label class="grid gap-1 font-semibold text-steel-900">Staff notes
                    <textarea name="staff_notes" rows="5" class="w-full rounded-[var(--radius-control)] border border-steel-500 bg-white p-3 text-base font-normal">{{ $r->staff_notes }}</textarea>
                </label>
                <button type="submit" class="inline-flex min-h-11 items-center rounded-[var(--radius-control)] bg-steel-900 px-4 font-semibold text-white">Save</button>
            </form>
        </div>
    </div>
</x-admin.layout>
