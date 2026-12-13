{{-- DIY solar PV installation tutorial: the videos and their steps (signed-in members only). --}}
@php
    use App\Support\DiyTutorial;
    use App\Support\Site;
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5 sm:p-8';
@endphp
<x-site-layout title="DIY Solar PV Installation Tutorial" path="/account/diy-tutorial" :noindex="true" :reviews-above-footer="false">
    <x-container class="py-10 sm:py-14">
        <div class="mx-auto max-w-4xl">
            <a href="/account" class="inline-flex min-h-11 items-center text-sm font-semibold text-steel-700 underline hover:text-steel-950">← Your account</a>
            <picture>
                <source type="image/webp" srcset="/images/diy-tutorial-banner-800.webp 800w, /images/diy-tutorial-banner-1200.webp 1200w, /images/diy-tutorial-banner-1600.webp 1600w" sizes="(min-width: 56rem) 56rem, 100vw">
                <img src="/images/diy-tutorial-banner-1200.jpg" srcset="/images/diy-tutorial-banner-800.jpg 800w, /images/diy-tutorial-banner-1200.jpg 1200w, /images/diy-tutorial-banner-1600.jpg 1600w" sizes="(min-width: 56rem) 56rem, 100vw"
                    width="1600" height="600" alt="DIY video tutorial: install your own solar PV system step by step, with the GoodWe 6kW hybrid inverter, the GoodWe Lynx A G4 16.1 kWh battery and 14 Jinko 650W solar panels"
                    class="mt-3 block h-auto w-full rounded-[var(--radius-panel)] border border-steel-200" fetchpriority="high">
            </picture>
            <p class="mt-6 text-sm font-semibold tracking-wide text-gold-800 uppercase">DIY video tutorial</p>
            <h1 class="mt-1 text-3xl font-extrabold text-steel-950 sm:text-4xl">Install your own solar PV system</h1>
            <p class="mt-4"><a href="/packages/6kw-hybrid-pv-system-materials-only" class="{{ \App\Support\Ui::button('primary') }}">Get the materials: 6kW Hybrid PV System – Materials Only</a></p>
            <p class="mt-3 text-lg text-steel-700">A 6kW GoodWe hybrid solar PV system, step by step: 14 × Jinko 650W solar panels (9.10 kWp), the GoodWe GW6000-ES-C10 hybrid inverter and the GoodWe Lynx A G4 16.1 kWh battery. <strong class="text-steel-950">Comes with a professionally designed diagram upon purchase.</strong></p>

            <div class="mt-6 grid gap-4 md:grid-cols-2">
                <section class="{{ $card }}">
                    <h2 class="text-lg font-bold text-steel-950">One-stop shop: the complete package</h2>
                    <p class="mt-2 text-steel-700">Every breaker, surge protector and cable is already sized and matched to this system, following the GoodWe manual and our layout drawing. No calculations needed: just install it.</p>
                </section>
                <section class="rounded-[var(--radius-panel)] border border-gold-500 bg-gold-50 p-5 sm:p-8">
                    <h2 class="text-lg font-bold text-steel-950">Important: safety first</h2>
                    <p class="mt-2 text-steel-800">Hire a <strong>licensed electrician</strong> to do the installation, and have it <strong>checked by an electrical engineer</strong> before power-up. DC and AC voltages in a solar PV system can kill.</p>
                </section>
            </div>

            <nav aria-label="Tutorial videos" class="mt-8">
                <ol class="flex flex-wrap gap-2">
                    @foreach ($videos as $v)
                        <li><a href="#{{ $v['key'] }}" class="inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-4 text-sm font-semibold text-steel-800 hover:border-steel-500">{{ $v['eyebrow'] }}</a></li>
                    @endforeach
                    @if (DiyTutorial::player('full', 'The full DIY tutorial video'))
                        <li><a href="#full-video" class="inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-4 text-sm font-semibold text-steel-800 hover:border-steel-500">Full video</a></li>
                    @endif
                </ol>
            </nav>

            @foreach ($videos as $v)
                @php $player = DiyTutorial::player($v['key'], $v['eyebrow'].': '.$v['title']); @endphp
                <section id="{{ $v['key'] }}" aria-labelledby="{{ $v['key'] }}-h" class="{{ $card }} mt-6 scroll-mt-28">
                    <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $v['eyebrow'] }} · {{ $v['length'] }}</p>
                    <h2 id="{{ $v['key'] }}-h" class="mt-1 text-xl font-bold text-steel-950 sm:text-2xl">{{ $v['title'] }}</h2>
                    <p class="mt-2 text-steel-700">{{ $v['intro'] }}</p>
                    <div class="relative mt-4 aspect-video w-full overflow-hidden rounded-xl bg-steel-950">
                        @if ($player)
                            <iframe src="{{ $player['src'] }}" title="{{ $player['title'] }}" loading="lazy" allowfullscreen
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                                class="absolute inset-0 h-full w-full border-0"></iframe>
                        @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-6 text-center">
                                <svg viewBox="0 0 24 24" aria-hidden="true" class="size-12 text-gold-400" fill="currentColor"><path d="M8 5.5v13l11-6.5z" /></svg>
                                <p class="text-lg font-semibold text-white">Video coming soon</p>
                            </div>
                        @endif
                    </div>
                    <details class="mt-5 rounded-lg border border-steel-200 bg-steel-50 p-4">
                        <summary class="cursor-pointer font-semibold text-steel-900">Full narration script</summary>
                        <div class="mt-3 space-y-3 text-steel-800">
                            @foreach ($v['steps'] as $step)
                                @if (preg_match('/^(Step \d+: [^.]+\.)\s(.*)$/su', $step, $m))
                                    <p><strong class="text-steel-950">{{ $m[1] }}</strong> {{ $m[2] }}</p>
                                @else
                                    <p>{{ $step }}</p>
                                @endif
                            @endforeach
                        </div>
                    </details>
                </section>
            @endforeach

            @php $full = DiyTutorial::player('full', 'The full DIY tutorial video'); @endphp
            @if ($full)
                <section id="full-video" aria-labelledby="full-video-h" class="{{ $card }} mt-8 scroll-mt-28">
                    <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">Full video</p>
                    <h2 id="full-video-h" class="mt-1 text-xl font-bold text-steel-950 sm:text-2xl">The complete tutorial in one video</h2>
                    <p class="mt-2 text-steel-700">The Introduction and Parts 1 to 4, from mounting the solar panels to commissioning.</p>
                    <div class="relative mt-4 aspect-video w-full overflow-hidden rounded-xl bg-steel-950">
                        <iframe src="{{ $full['src'] }}" title="{{ $full['title'] }}" loading="lazy" allowfullscreen
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                            class="absolute inset-0 h-full w-full border-0"></iframe>
                    </div>
                </section>
            @endif

            <section class="{{ $card }} mt-8 text-center">
                <h2 class="text-lg font-bold text-steel-950">Need help with commissioning?</h2>
                <p class="mt-2 text-steel-700">Free technical support for our clients. Call Sales at <a href="tel:+639694712098" class="font-semibold text-steel-950 underline">0969 471 2098</a> and our engineers will assist you.</p>
            </section>
        </div>
    </x-container>
</x-site-layout>
