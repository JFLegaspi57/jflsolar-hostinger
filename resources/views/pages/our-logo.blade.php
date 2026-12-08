{{-- About Us > Our Logo: JF's own words about the meaning of the JFL Solar logo (text as he wrote it). --}}
@php
    $url = \App\Support\Site::url('/about/our-logo');
    $verse = 'border-left: 4px solid #f5a000; background: #fff8e6; border-radius: 0 .75rem .75rem 0; padding: 1rem 1.25rem;';
@endphp
<x-site-layout title="The Heart Behind the JFL Solar Logo" path="/about/our-logo" :reviews-above-footer="false"
    description="The meaning of the JFL Solar logo: the sun, the Cross at its center, and the letters of JF (Jon Frank) Legaspi's name with the C for Christ. A business built on faith.">
    <style>
        .logo-story { display: grid; gap: 2rem; }
        @media (min-width: 900px) { .logo-story { grid-template-columns: minmax(0, 22rem) minmax(0, 1fr); gap: 3rem; align-items: start; } .logo-story-figure { position: sticky; top: 7rem; } }
        .logo-story p { line-height: 1.7; }
    </style>
    <div class="border-b border-steel-200 bg-steel-50">
        <x-container class="py-10 sm:py-14">
            <x-breadcrumbs :items="[['href' => '/', 'label' => 'Home'], ['href' => '/about', 'label' => 'About Us'], ['label' => 'Our Logo']]" />
            <p class="mt-6 text-sm font-bold tracking-wide uppercase" style="color: #a16207">About JFL Solar</p>
            <h1 class="mt-2 max-w-3xl text-3xl font-extrabold text-steel-950 sm:text-4xl">The Heart Behind the JFL Solar Logo</h1>
            <p class="mt-3 text-lg font-semibold text-steel-700">Why we stand out? Read...</p>
        </x-container>
    </div>

    <x-container class="py-10 sm:py-14">
        <div class="logo-story">
            <figure class="logo-story-figure mx-auto w-full" style="max-width: 22rem">
                <picture>
                    <source type="image/webp" srcset="/images/jfl-solar-logo-heart-800.webp">
                    <img src="/images/jfl-solar-logo-heart-800.jpg" width="800" height="803" alt="The JFL Solar logo: a sun at the upper left and, in dark blue, the letters J, F and C forming a cross, with the words JFL Solar below"
                        class="block h-auto w-full rounded-[var(--radius-panel)] border border-steel-200 bg-white shadow-sm">
                </picture>
                <figcaption class="mt-3 text-center text-sm text-steel-600">The JFL Solar logo</figcaption>
            </figure>

            <article class="max-w-3xl text-steel-800" style="font-size: 1.075rem">
                <p>At first glance, you see a sun - the source of the energy we harness. But look closer, and you will find the foundation of why we do what we do.</p>

                <h2 class="mt-8 text-2xl font-bold text-steel-950">The Cross</h2>
                <p class="mt-3">At the center of our logo stands the Cross, a reminder of God’s greatest love for mankind. It represents the sacrifice of His only begotten Son, through whose blood we are redeemed and by whose stripes we are healed. Because of this finished work, no further sacrifice is needed; we operate from a place of grace.</p>

                <h2 class="mt-8 text-2xl font-bold text-steel-950">If you look at the design's intricate details</h2>
                <ul class="mt-3" style="display: grid; gap: 1rem; padding-left: 0; list-style: none">
                    <li class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                        <p><strong class="text-steel-950">The "I" at the top:</strong> Tilt your head to the left, and you’ll see it. This represents me, JF (Jon Frank) Legaspi - a reminder that I am saved by the mercy and grace of the Father.</p>
                    </li>
                    <li class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                        <p><strong class="text-steel-950">The "J", "F", and "C":</strong> Following the curves of the design, the letters of my name emerge, intertwined with the "C" for Christ.</p>
                    </li>
                </ul>

                <h2 class="mt-8 text-2xl font-bold text-steel-950">The Bottom Line</h2>
                <p class="mt-3">This logo is a testimony. It signifies that without Christ, I can do nothing. JFL Solar isn't just a business; it is a work built on faith.</p>

                <div class="mt-8" style="display: grid; gap: 1rem">
                    <blockquote style="{{ $verse }}">
                        <p class="font-semibold text-steel-950">John 3:16</p>
                        <p class="mt-1">"For God so loved the world that he gave his one and only Son, that whoever believes in him shall not perish but have eternal life."</p>
                    </blockquote>
                    <blockquote style="{{ $verse }}">
                        <p class="font-semibold text-steel-950">John 15:5</p>
                        <p class="mt-1">Jesus says: "I am the vine, you are the branches. He who abides in Me, and I in him, bears much fruit; for without Me you can do nothing."</p>
                    </blockquote>
                    <blockquote style="{{ $verse }}">
                        <p class="font-semibold text-steel-950">John 1:1, 14</p>
                        <p class="mt-1">"In the beginning was the Word, and the Word was with God, and the Word was God... And the Word became flesh and dwelt among us".</p>
                    </blockquote>
                </div>

                <div class="mt-10 rounded-[var(--radius-panel)] p-6 text-white" style="background: #1f2a3c">
                    <p class="text-xl font-extrabold">Like &amp; Share if you believe that Jesus Christ is GOD. 👍</p>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($url) }}" target="_blank" rel="noopener" class="mt-4 inline-flex min-h-11 items-center gap-2 rounded-[var(--radius-control)] px-5 font-semibold" style="background: #ffb800; color: #1f2a3c">Share on Facebook<span class="sr-only"> (opens in a new tab)</span></a>
                </div>
            </article>
        </div>
    </x-container>
</x-site-layout>
