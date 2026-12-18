{{-- Your account → Price list: the weekly price list shown inside the website (header, menu, footer),
     with a Download PDF button. The sheet itself is /account/price-list/sheet, framed by this page. --}}
@php
    use App\Support\Ui;
    $file = 'JFL Solar - Price List - Week of '.$date->format('M j, Y').'.pdf';
@endphp
<x-site-layout title="Price List" path="/account/price-list" :noindex="true" :reviews-above-footer="false">
    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl">
            <a href="/account" class="inline-flex min-h-11 items-center text-sm font-semibold text-steel-700 underline hover:text-steel-950">← Your account</a>
            <p class="mt-2 text-sm font-semibold tracking-wide text-steel-600 uppercase">Your account</p>
            <h1 class="mt-1 text-3xl font-extrabold text-steel-950 sm:text-4xl">Price List</h1>
            <p class="mt-3 text-steel-700">All our products in one list, in Philippine pesos, VAT exclusive. Weekly edition of {{ $date->format('M j, Y') }}@if ($nextUpdate); next update Sunday, {{ $nextUpdate->format('M j') }}@endif.</p>
            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="button" id="pl-dl" class="{{ Ui::button('primary') }}">Download PDF</button>
                <a href="/account/price-list/sheet" target="_blank" rel="noopener" class="{{ Ui::button('secondary') }}">Open full screen</a>
                <span id="pl-note" class="text-sm text-steel-600">Saves “{{ $file }}”.</span>
            </div>
            <div class="mt-6 overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-white">
                <iframe id="pl-frame" src="/account/price-list/sheet" title="JFL Solar price list" class="block w-full" style="height:1100px;border:0" loading="eager"></iframe>
            </div>
        </div>
    </x-container>
    <script>
    (function () {
        var f = document.getElementById('pl-frame'), btn = document.getElementById('pl-dl'), note = document.getElementById('pl-note');
        // Grow the frame to the sheet's full height, so the page scrolls as one.
        function size() { try { var d = f.contentDocument; if (d && d.body) f.style.height = Math.max(400, d.documentElement.scrollHeight) + 'px'; } catch (e) {} }
        f.addEventListener('load', function () {
            size(); setTimeout(size, 500); setTimeout(size, 1500);
            try { f.contentWindow.addEventListener('resize', function () { setTimeout(size, 50); }); } catch (e) {}
        });
        btn.addEventListener('click', function () {
            try {
                var d = f.contentDocument, dl = d.getElementById('dl'), inner = d.getElementById('dlnote');
                if (!dl) throw 0;
                btn.disabled = true; note.textContent = 'Preparing PDF…';
                dl.click();
                var t = setInterval(function () { if (!dl.disabled) { clearInterval(t); btn.disabled = false; note.textContent = inner.textContent; size(); } }, 300);
            } catch (e) { window.open('/account/price-list/sheet', '_blank'); }
        });
    })();
    </script>
</x-site-layout>
