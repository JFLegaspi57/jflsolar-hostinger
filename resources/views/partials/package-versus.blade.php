{{-- Introductory vs Full Package of the same size, on both package pages (JF, 30 Dec 2026). Above the components list. --}}
@php
    $vsKw = rtrim(rtrim(number_format((float) $vs['full']->inverter_kw, 1), '0'), '.');
    $other = $vs['current'] === 'intro' ? $vs['full'] : $vs['intro'];
@endphp
<section aria-labelledby="versus-title" data-package-versus>
    <h2 id="versus-title" class="mb-1 text-xl font-bold text-steel-950">{{ $vsKw }}kW Introductory vs {{ $vsKw }}kW Full Package</h2>
    <p class="mb-3 text-steel-600">Same size of inverter. Here is what each package gives you.</p>
    <div class="overflow-x-auto rounded-[var(--radius-panel)] border border-steel-200">
        <table class="w-full min-w-[34rem] table-fixed text-left text-[0.95rem]">
            <caption class="sr-only">{{ $vsKw }}kW Introductory Package compared with the {{ $vsKw }}kW Full Package</caption>
            <thead class="bg-steel-50 text-xs tracking-wide text-steel-600 uppercase">
                <tr>
                    <th scope="col" class="w-[32%] px-4 py-2.5 font-semibold"><span class="sr-only">Item</span></th>
                    <th scope="col" class="px-4 py-2.5 font-semibold">Introductory @if ($vs['current'] === 'intro')<span class="font-normal normal-case">(this package)</span>@endif</th>
                    <th scope="col" class="bg-gold-50 px-4 py-2.5 font-semibold">Full Package @if ($vs['current'] === 'full')<span class="font-normal normal-case">(this package)</span>@endif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-steel-200">
                @foreach ($vs['rows'] as [$label, $a, $b])
                    <tr>
                        <th scope="row" class="px-4 py-2.5 font-semibold text-steel-700">{{ $label }}</th>
                        <td class="px-4 py-2.5 text-steel-800 tabular">{{ $a }}</td>
                        <td class="bg-gold-50 px-4 py-2.5 text-steel-900 tabular">{{ $b }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        @foreach ([['Why the Full Package', $vs['fullPros'], 'sun', 'text-gold-800'], ['Why the Introductory', $vs['introPros'], 'check', 'text-ok-700']] as [$title, $items, $icon, $tone])
            @if ($items)
                <div class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                    <h3 class="mb-2 font-bold text-steel-950">{{ $title }}</h3>
                    <ul class="space-y-1.5">
                        @foreach ($items as $x)
                            <li class="flex items-start gap-2 text-[0.95rem] text-steel-800"><x-icon :name="$icon" class="mt-1 size-4 shrink-0 {{ $tone }}" />{{ $x }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach
    </div>
    <div class="mt-4 flex flex-wrap gap-3">
        <a href="/packages/{{ $other->slug }}" class="{{ \App\Support\Ui::button('secondary', 'md') }}">View the {{ $vsKw }}kW {{ $vs['current'] === 'intro' ? 'Full Package' : 'Introductory Package' }}</a>
        <a href="{{ $vs['compare'] }}" class="{{ \App\Support\Ui::button('ghost', 'md') }}">Compare side by side</a>
    </div>
    <p class="mt-2 text-sm text-steel-600">Estimated figures, worked out the same way as the Production Forecast & Financial Analysis above. Prices are VAT exclusive.</p>
</section>
