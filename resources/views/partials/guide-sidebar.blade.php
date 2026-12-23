{{-- Floating side panel on the guide pages: links to every guide and the FAQ. $tl = Tagalog page. Sticky on large screens; at the end on phones. --}}
@php
    $tl = ! empty($tl);
    $links = $tl ? [
        ['/technical-support', 'Technical support'],
        ['/net-metering/tagalog', 'Gabay sa net metering'],
        ['/hybrid-pv-system-guide/tagalog', 'Paano gumagana ang hybrid Solar PV System'],
        ['/grid-tied-pv-system-guide/tagalog', 'Paano gumagana ang grid-tied Solar PV System'],
        ['/off-grid-pv-system-guide/tagalog', 'Paano gumagana ang off-grid Solar PV System'],
        ['/faq/tagalog', 'Mga madalas itanong (FAQ)'],
    ] : [
        ['/technical-support', 'Technical support'],
        ['/net-metering', 'Net metering guide'],
        ['/hybrid-pv-system-guide', 'How a hybrid Solar PV System works'],
        ['/grid-tied-pv-system-guide', 'How a grid-tied Solar PV System works'],
        ['/off-grid-pv-system-guide', 'How an off-grid Solar PV System works'],
        ['/faq', 'Frequently asked questions'],
    ];
    $here = '/'.trim(request()->path(), '/');
@endphp
@once
    <style>
        .gd-layout { display: block; }
        .gd-side { margin-top: 2.5rem; }
        @media (min-width: 64rem) {
            .gd-layout { display: grid; grid-template-columns: minmax(0, 48rem) 17rem; gap: 3rem; align-items: start; }
            .gd-layout > .hg, .gd-layout > .nm { max-width: none !important; }
            .gd-side { margin-top: 0; position: sticky; top: 6.5rem; }
        }
        .gd-side a.gd-link { display: flex; align-items: center; gap: .5rem; min-height: 2.75rem; padding: .45rem .6rem; border-radius: var(--radius-control); color: var(--color-steel-800); font-weight: 600; line-height: 1.3; }
        .gd-side a.gd-link:hover, .gd-side a.gd-link:focus-visible { background: var(--color-steel-50); color: var(--color-steel-950); }
        .gd-side a.gd-link[aria-current=page] { background: var(--color-gold-50); color: var(--color-steel-950); box-shadow: inset 3px 0 0 var(--color-gold-500); }
    </style>
@endonce
<aside class="gd-side" aria-labelledby="gd-side-title">
    <div class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4" style="box-shadow: 0 4px 18px rgb(15 23 42 / .06)">
        <p id="gd-side-title" class="px-2 text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $tl ? 'Mga gabay' : 'Guides' }}</p>
        <ul class="mt-2 space-y-1">
            @foreach ($links as [$href, $label])
                <li><a href="{{ $href }}" class="gd-link" @if ($here === $href) aria-current="page" @endif><x-icon name="file" class="size-4 shrink-0 text-gold-800" />{{ $label }}</a></li>
            @endforeach
        </ul>
        <a href="{{ $tl ? '/faq/tagalog' : '/faq#ask' }}" class="mt-3 flex min-h-11 items-center justify-center rounded-[var(--radius-control)] bg-gold-500 px-4 font-semibold text-steel-950 hover:bg-gold-400">{{ $tl ? 'May tanong ka?' : 'Ask a question' }}</a>
    </div>
</aside>
