{{-- Downloads: datasheets and user manuals of the products on the website, by brand (signed-in members only). --}}
@php
    use App\Support\Ui;
    $slug = fn (string $b) => 'brand-'.\Illuminate\Support\Str::slug($b);
    $pdfBtn = 'inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] border border-steel-300 bg-white px-3 text-sm font-semibold text-steel-900 hover:border-steel-600';
@endphp
<x-site-layout title="Downloads" path="/account/downloads" :noindex="true" :reviews-above-footer="false">
    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl">
            <a href="/account" class="inline-flex min-h-11 items-center text-sm font-semibold text-steel-700 underline hover:text-steel-950">← Your account</a>
            <p class="mt-2 text-sm font-semibold tracking-wide text-steel-600 uppercase">Your account</p>
            <h1 class="mt-1 text-3xl font-extrabold text-steel-950 sm:text-4xl">Downloads</h1>
            <p class="mt-2 max-w-2xl text-steel-700">Datasheets and user manuals of the products we carry, all in one place. {{ $count }} {{ $count === 1 ? 'product' : 'products' }}, sorted by brand.</p>

            @if ($brands->isEmpty())
                <p class="mt-8 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 text-steel-700">No datasheets or manuals yet. Please check again soon.</p>
            @else
                <div class="mt-6">
                    <label for="dl-q" class="mb-1 block text-sm font-semibold text-steel-900">Search a product or model</label>
                    <input id="dl-q" type="search" placeholder="e.g. GW8000, Lynx, 650W" class="min-h-11 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 text-base text-steel-900 focus:border-steel-900" autocomplete="off">
                    <p id="dl-none" class="mt-3 text-steel-700" hidden>No product matches your search.</p>
                </div>
                <nav aria-label="Brands" class="mt-5">
                    <ul class="flex flex-wrap gap-2">
                        @foreach ($brands as $brand => $items)
                            <li><a href="#{{ $slug($brand) }}" class="inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-4 text-sm font-semibold text-steel-800 hover:border-steel-500">{{ $brand }} <span class="ml-1 text-steel-500">({{ $items->count() }})</span></a></li>
                        @endforeach
                    </ul>
                </nav>

                @foreach ($brands as $brand => $items)
                    <section id="{{ $slug($brand) }}" class="mt-8 scroll-mt-28" data-dl-brand>
                        <h2 class="text-xl font-bold text-steel-950">{{ $brand }}</h2>
                        <ul class="mt-3 divide-y divide-steel-200 overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                            @foreach ($items as $p)
                                <li class="flex flex-wrap items-center justify-between gap-3 p-4" data-dl-item data-dl-text="{{ mb_strtolower($p->name.' '.$p->brand.' '.$p->model.' '.$p->sku.' '.($p->category?->name ?? '')) }}">
                                    <div class="min-w-0">
                                        <a href="/products/{{ $p->slug }}" class="font-semibold text-steel-950 underline-offset-2 hover:underline">{{ $p->name }}</a>
                                        <p class="text-sm text-steel-600">{{ $p->category?->name }}@if ($p->model) · {{ $p->model }}@endif</p>
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        @if ($p->datasheet)
                                            <a href="{{ $p->datasheet->url() }}" class="{{ $pdfBtn }}" target="_blank" rel="noopener" download><x-icon name="file" class="size-4" /> Datasheet</a>
                                        @endif
                                        @if ($p->manual)
                                            <a href="{{ $p->manual->url() }}" class="{{ $pdfBtn }}" target="_blank" rel="noopener"@if (! $p->manual->externalUrl()) download @endif><x-icon name="file" class="size-4" /> User manual</a>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
                <p class="mt-10 text-sm text-steel-600">Need a document that isn't here? Message us on WhatsApp or Viber at 0906 595 8757 (working hours: 3 PM to 9 PM, Philippine time).</p>
                <script>
                    (function () {
                        var q = document.getElementById('dl-q'), none = document.getElementById('dl-none');
                        q.addEventListener('input', function () {
                            var t = q.value.trim().toLowerCase().split(/\s+/).filter(Boolean), any = false;
                            document.querySelectorAll('[data-dl-brand]').forEach(function (sec) {
                                var shown = 0;
                                sec.querySelectorAll('[data-dl-item]').forEach(function (li) {
                                    var hay = li.getAttribute('data-dl-text'), ok = t.every(function (w) { return hay.indexOf(w) >= 0; });
                                    li.hidden = !ok; if (ok) shown++;
                                });
                                sec.hidden = shown === 0; if (shown) any = true;
                            });
                            none.hidden = any;
                        });
                    })();
                </script>
            @endif
        </div>
    </x-container>
</x-site-layout>
