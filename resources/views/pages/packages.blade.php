@php
    // Button order: All packages, Materials Only, Build Your Own (its own page), Complete Packages.
    $filters = ['all' => 'All packages', 'materials' => 'Materials Only', 'build' => 'Build Your Own', 'complete' => 'Complete Packages'];
    $btn = 'inline-flex min-h-11 shrink-0 items-center rounded-[var(--radius-control)] bg-steel-900 px-4 text-sm font-semibold text-white hover:bg-steel-800 disabled:cursor-not-allowed disabled:opacity-50';
    $intro = match ($active) {
        'duo' => 'Duo Package Combos: a hybrid inverter and a battery, matched and ready to go (equipment only, no solar panels). Ideal for professional DIYers and installers. We’re offering technical assistance from installation, commissioning up to even troubleshooting of the system.',
        'trio' => 'Trio Package Combos: the hybrid inverter, battery and solar panels in one bundle (equipment only). Ideal for professional DIYers and installers. We’re offering technical assistance from installation, commissioning up to even troubleshooting of the system.',
        'diy' => 'DIY Kit: every material of a complete hybrid Solar PV System, ready to install (supply only, no installation). DIY or hire your own installer. We’re offering technical assistance from installation, commissioning up to even troubleshooting of the system.',
        'materials' => 'Includes three main components, the inverter, battery and solar panels only. A highly customizable bundle ideal for professional DIYers and professional installers. We’re offering technical assistance from installation, commissioning up to even troubleshooting of the system.',
        // Matches what the Complete packages list as included; no promises beyond that.
        'complete' => new \Illuminate\Support\HtmlString(e('Everything done for you: the inverter, battery and solar panels plus mounting, cables and safety devices, with site assessment, system design, installation and commissioning by our team. We’ll also show you how your system works and how to monitor it on the mobile app. The final price is confirmed after the site ocular inspection.').' <a href="/packages/pricing" class="pkg-intro-link">How our package pricing works →</a>'),
        'introductory' => new \Illuminate\Support\HtmlString(e('Our Introductory Packages: complete hybrid PV systems with installation at an entry-level price, with fewer solar panels and batteries to start with. You can add more panels and batteries later, up to the Full Package. The final price is confirmed after the site ocular inspection.').' <a href="/packages/pricing" class="pkg-intro-link">How our package pricing works →</a>'),
        'full' => new \Illuminate\Support\HtmlString(e('Our Full Packages: complete hybrid PV systems with installation, sized to cover your whole household use, with the full solar array and battery storage. The final price is confirmed after the site ocular inspection.').' <a href="/packages/pricing" class="pkg-intro-link">How our package pricing works →</a>'),
        default => new \Illuminate\Support\HtmlString('Three ways to go solar with us. <a href="/packages?type=materials" class="pkg-intro-link">Materials Only</a>: the inverter, battery and solar panels, for DIYers and installers. <a href="/packages/build-your-own" class="pkg-intro-link">Build Your Own</a>: pick every part and see your total as you go. <a href="/packages?type=complete" class="pkg-intro-link">Complete packages</a>: supply, installation and commissioning, done for you.'),
    };
@endphp
<x-site-layout title="Solar Packages" path="/packages" :reviews-above-footer="false" description="JFL Solar packages: Materials Only bundles (inverter, battery and solar panels), Build Your Own with a price for every part, and Complete packages with installation. Compare inverter kW, array kWp, battery kWh and prices.">
    <x-slot:head>
        <style>
            .pkg-intro-link { color: #fff; font-weight: 700; text-decoration: none; transition: color .15s ease; }
            .pkg-intro-link:hover, .pkg-intro-link:focus-visible { color: var(--color-gold-400); }
            @media (prefers-reduced-motion: reduce) { .pkg-intro-link { transition: none; } }
        </style>
    </x-slot:head>
    <x-page-hero eyebrow="Packages" :title="match ($active) { 'materials' => 'Materials Only', 'duo' => 'Duo Package Combos', 'trio' => 'Trio Package Combos', 'diy' => 'DIY Kit', 'complete' => 'Complete packages', 'introductory' => 'Introductory Packages', 'full' => 'Full Packages', default => 'Solar packages' }" :intro="$intro"
        image="/images/packages-vents-1280.jpg" srcset="/images/packages-vents-640.jpg 640w, /images/packages-vents-960.jpg 960w, /images/packages-vents-1280.jpg 1280w"
        imageAlt="Long rows of solar panels installed on a commercial metal roof with roof vents" focus="45% 55%">
        <p class="mt-5 text-xl font-extrabold text-gold-400">Sagot ka namin!</p>
    </x-page-hero>

    <x-container class="pt-10 pb-24">
        {{-- All filter buttons on one line (JF, 31 Dec 2026); they wrap only when the screen is too narrow. --}}
        <div class="-mx-1 flex flex-wrap items-center gap-x-3 gap-y-2">
        <nav aria-label="Package type" class="flex flex-wrap gap-2">
            @foreach ($filters as $key => $label)
                @if ($key === 'build')
                    <a href="/packages/build-your-own" class="inline-flex min-h-11 items-center gap-1.5 rounded-full border border-gold-500 bg-gold-50 px-4 text-sm font-semibold text-steel-900 hover:border-steel-900"><x-icon name="tools" class="size-4" /> {{ $label }}</a>
                @else
                    <a href="{{ $key === 'all' ? '/packages' : '/packages?type='.$key }}" @if ($active === $key || ($key === 'materials' && in_array($active, ['duo', 'trio', 'diy'], true)) || ($key === 'complete' && in_array($active, ['introductory', 'full'], true))) aria-current="page" @endif
                        class="inline-flex min-h-11 items-center rounded-full border border-steel-300 px-4 text-sm font-semibold text-steel-800 hover:border-steel-900 aria-[current=page]:border-steel-900 aria-[current=page]:bg-steel-900 aria-[current=page]:text-white">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        @if (in_array($active, ['materials', 'duo', 'trio', 'diy'], true))
            {{-- The three kinds of Materials Only bundle. --}}
            <span aria-hidden="true" class="hidden h-7 w-px bg-steel-300 sm:block"></span>
            <nav aria-label="Materials Only bundles" class="flex flex-wrap gap-2">
                @foreach (['materials' => 'All Materials Only', 'duo' => 'Duo Package', 'trio' => 'Trio Package', 'diy' => 'DIY Kit'] as $key => $label)
                    <a href="/packages?type={{ $key }}" @if ($active === $key) aria-current="page" @endif
                        style="min-height: 2.5rem; padding-inline: .875rem" class="inline-flex items-center rounded-full border border-gold-500 text-sm font-semibold text-steel-800 hover:border-steel-900 aria-[current=page]:bg-gold-500 aria-[current=page]:text-steel-950">{{ $label }}</a>
                @endforeach
            </nav>
        @endif
        @if (in_array($active, ['complete', 'introductory', 'full'], true))
            {{-- The two kinds of Complete package. --}}
            <span aria-hidden="true" class="hidden h-7 w-px bg-steel-300 sm:block"></span>
            <nav aria-label="Complete packages" class="flex flex-wrap gap-2">
                @foreach (['complete' => 'All Complete Packages', 'introductory' => 'Introductory Package', 'full' => 'Full Package'] as $key => $label)
                    <a href="/packages?type={{ $key }}" @if ($active === $key) aria-current="page" @endif
                        style="min-height: 2.5rem; padding-inline: .875rem" class="inline-flex items-center rounded-full border border-gold-500 text-sm font-semibold text-steel-800 hover:border-steel-900 aria-[current=page]:bg-gold-500 aria-[current=page]:text-steel-950">{{ $label }}</a>
                @endforeach
            </nav>
        @endif
        </div>
        <p class="mt-4 text-sm text-steel-600" role="status">{{ $shown->count() }} {{ $shown->count() === 1 ? 'package' : 'packages' }}</p>

        <form id="compare-form" action="/packages/compare" method="get" aria-label="Compare packages"></form>
        @php $comparable = $shown->reject(fn ($p) => $p->posterImage())->count(); @endphp
        @if ($comparable > 1)
            {{-- Compare controls. In page flow: instructions + submit (works without JS).
                 After the first selection (JS): a compact sticky bar so the action stays reachable. --}}
            <div class="mt-4" data-compare-bar="compare-form" data-max="3">
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-[var(--radius-control)] border border-steel-200 bg-steel-50 px-4 py-2.5">
                    <p class="text-sm text-steel-700" data-compare-status>Tick “Compare” on 2 or 3 packages to see them side by side.</p>
                    <button type="submit" form="compare-form" class="{{ $btn }}" data-compare-submit>Compare selected</button>
                </div>
                <div class="fixed inset-x-0 bottom-0 z-30 hidden border-t border-steel-200 bg-white/95 shadow-[0_-4px_16px_rgb(0_0_0/0.06)] backdrop-blur" data-compare-sticky>
                    <div class="mx-auto flex max-w-[76rem] items-center justify-between gap-3 px-4 py-2.5 sm:px-6 lg:px-8">
                        <p class="text-sm font-semibold text-steel-800" role="status" aria-live="polite" data-compare-live></p>
                        <button type="submit" form="compare-form" class="{{ $btn }}" data-compare-submit>Compare</button>
                    </div>
                </div>
            </div>
        @endif
        @auth
            @php $installedShown = $shown->filter(fn ($p) => $p->package_type === 'installed_system' && $p->price_php); @endphp
            @if ($installedShown->isNotEmpty())
                {{-- Staff only (signed in to the admin): a materials-only quotation of each complete package. --}}
                <div class="mt-6 p-4" style="border:1px dashed #b42318;border-radius:var(--radius-panel);background:#fff">
                    <p class="font-semibold" style="color:#b42318">Materials Only Quotation (staff only)</p>
                    <p class="mt-1 text-sm text-steel-600">Every item of the package with its price, without installation. Opens the quotation, ready to download as PDF (with its Office Copy).</p>
                    <div class="mt-3" style="display:flex;flex-wrap:wrap;gap:.5rem">
                        @foreach ($installedShown as $p)
                            <a href="/admin/packages/{{ $p->slug }}/materials-quotation" target="_blank" rel="noopener" onclick="var w = window.open(this.href, 'jflMaterials', 'popup,width=820,height=1000'); if (w) { w.focus(); return false; }" style="display:inline-flex;align-items:center;min-height:2.75rem;padding:0 .9rem;border-radius:var(--radius-control);border:1px solid #b42318;color:#b42318;font-weight:600;font-size:.9rem">{{ $p->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        @endauth
        @if ($shown->isNotEmpty())
            @php
                // The packages shown, grouped by kind (Duo, Trio, Introductory, Full), each group with its own label colors
                // (the same colors as the group's posters). Anything that fits none of them goes in a last, plain group.
                $kindOf = fn ($p) => $p->package_type === 'installed_system'
                    ? (str_ends_with((string) $p->slug, '-introductory') ? 'introductory' : 'full')
                    : (str_contains((string) $p->slug, '-duo-package') ? 'duo' : (str_contains((string) $p->slug, '-trio-package') ? 'trio' : (str_contains((string) $p->slug, '-diy-kit') ? 'diy' : 'other')));
                $groups = [
                    'duo' => ['Duo Package', 'Materials only', 'Hybrid inverter + battery, matched and ready to go. No solar panels.', '/packages?type=duo', '#ffb004', '#1f2733', '#ffb004'],
                    'trio' => ['Trio Package', 'Materials only', 'Hybrid inverter, battery and solar panels in one bundle.', '/packages?type=trio', '#475262', '#ffffff', '#475262'],
                    'diy' => ['DIY Kit', 'Materials only', 'A complete hybrid Solar PV System kit, ready to install: DIY or hire your own installer.', '/packages?type=diy', '#f5a000', '#1f2733', '#f5a000'],
                    'introductory' => ['Introductory Package', 'Complete, with installation', 'Entry-level price: fewer panels and batteries to start with. Add more later, up to the Full Package.', '/packages?type=introductory', '#fff4d9', '#8a5300', '#e8a93a'],
                    'full' => ['Full Package', 'Complete, with installation', 'The full solar array and battery storage, sized for your whole household use.', '/packages?type=full', '#1f2a3c', '#ffb800', '#1f2a3c'],
                    'other' => ['Other packages', '', '', null, '#f0f2f5', '#1f2733', '#c3cad3'],
                ];
                $grouped = $shown->groupBy($kindOf);
                $firstGroup = true;
            @endphp
            @foreach ($groups as $kind => [$gLabel, $gKind, $gText, $gHref, $gBg, $gFg, $gLine])
                @continue(! $grouped->has($kind))
                <section aria-labelledby="pkg-group-{{ $kind }}" style="margin-top: {{ $firstGroup ? '1.5rem' : '3rem' }}" data-pkg-group="{{ $kind }}">
                    @php $firstGroup = false; @endphp
                    <div class="flex flex-wrap items-center gap-y-2 pb-3" style="column-gap: .75rem; border-bottom: 3px solid {{ $gLine }}">
                        <h2 id="pkg-group-{{ $kind }}" class="inline-flex items-center rounded-full px-4 text-base font-extrabold tracking-wide uppercase"
                            style="min-height: 2.5rem; background: {{ $gBg }}; color: {{ $gFg }}; @if ($kind === 'introductory') border: 2px solid #e8a93a; @endif">{{ $gLabel }}</h2>
                        @if ($gKind)<span class="text-sm font-semibold text-steel-700">{{ $gKind }}</span>@endif
                        <span class="text-sm text-steel-500">· {{ $grouped[$kind]->count() }} {{ $grouped[$kind]->count() === 1 ? 'package' : 'packages' }}</span>
                        @if ($gHref && $active !== $kind)<a href="{{ $gHref }}" class="ml-auto text-sm font-semibold text-steel-800 underline underline-offset-2 hover:text-steel-950">See only {{ $gLabel }}s</a>@endif
                    </div>
                    @if ($gText)<p class="mt-3 max-w-3xl text-steel-600">{{ $gText }}</p>@endif
                    <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3" data-card-grid>
                        @foreach ($grouped[$kind] as $pkg)
                            <x-package-card :pkg="$pkg" heading="h3" compare-form="compare-form" show-image />
                        @endforeach
                    </div>
                </section>
            @endforeach
        @else
            <div class="mt-6 rounded-[var(--radius-panel)] border border-dashed border-steel-300 p-8 text-center">
                <p class="font-semibold text-steel-900">No packages in this category yet.</p>
                <p class="mt-1 text-steel-600"><a href="/contact#quote" class="font-semibold underline">Request a quotation</a> and we will recommend a system.</p>
            </div>
        @endif
    </x-container>
    @include('partials.card-motion', ['grids' => '[data-card-grid]'])
</x-site-layout>
