{{-- About Us > Job Opening: current job openings at JFL Solar (Dec 2026: Sales Assistant). --}}
@php
    $mail = 'mailto:info@jflsolar.ph?subject='.rawurlencode('Sales Assistant – Your Full Name');
    $roof = fn (int $w) => '/images/home-roof2-'.$w.'.jpg';
    $dot = 'mt-2 h-2.5 w-2.5 flex-none rounded-sm bg-gold-500';
@endphp
<x-site-layout title="Job Opening – Sales Assistant" path="/job-opening" :reviews-above-footer="false"
    description="JFL Solar is hiring a full-time Sales Assistant in Dasmariñas, Cavite: basic monthly salary, food allowance and a very attractive commission. Send your CV to info@jflsolar.ph.">
    <x-page-hero eyebrow="Job Opening" title="We're hiring: Sales Assistant" intro="Join the JFL Solar team in Dasmariñas, Cavite and help families and businesses switch to Solar PV Systems, the right way."
        :image="$roof(1280)" :srcset="collect([640, 960, 1280])->map(fn ($w) => $roof($w).' '.$w.'w')->implode(', ')" imageAlt="Two JFL Solar technicians working on a rooftop Solar PV System" focus="5% 55%" />

    <x-container class="py-12 sm:py-16">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,24rem)] lg:gap-14">
            <div class="min-w-0">
                <div class="flex flex-wrap gap-2 text-sm font-semibold">
                    <span class="rounded-full bg-steel-100 px-3 py-1.5 text-steel-800">Full-time</span>
                    <span class="rounded-full bg-steel-100 px-3 py-1.5 text-steel-800">📍 Office &amp; warehouse, Dasmariñas, Cavite</span>
                </div>
                <p class="mt-5 rounded-2xl bg-gold-100 px-5 py-4 text-lg font-bold text-steel-950 sm:text-xl">💰 Basic monthly salary + food allowance + very attractive commission</p>

                <div class="mt-8 grid gap-6 sm:grid-cols-2">
                    <section class="rounded-2xl border border-steel-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold tracking-wide text-gold-800 uppercase">What you'll do</h2>
                        <ul class="mt-4 space-y-3 text-steel-800">
                            @foreach (['Assist customers by phone, chat, email and walk-in', 'Prepare quotations, delivery receipts and pick-up lists', 'Process orders, payments and pickups / Lalamove deliveries', 'Keep order and inventory records up to date', 'Support the sales team and our technical staff'] as $t)
                                <li class="flex gap-3"><span class="{{ $dot }}" aria-hidden="true"></span><span>{{ $t }}</span></li>
                            @endforeach
                        </ul>
                    </section>
                    <section class="rounded-2xl border border-steel-200 bg-white p-6 shadow-sm">
                        <h2 class="text-lg font-bold tracking-wide text-gold-800 uppercase">What we're looking for</h2>
                        <ul class="mt-4 space-y-3 text-steel-800">
                            @foreach (['Must live in Cavite', 'With a valid driver\'s license', 'College graduate or undergraduate (business, engineering or related course)', 'Good communication skills in English and Filipino', 'Computer literate (Google Sheets / MS Office, email)', 'Organized, honest and customer-friendly', 'Knowledge of Solar PV Systems is a plus — we train you', 'Basic knowledge of AI tools (e.g. ChatGPT) is a plus'] as $t)
                                <li class="flex gap-3"><span class="{{ $dot }}" aria-hidden="true"></span><span>{{ $t }}</span></li>
                            @endforeach
                        </ul>
                    </section>
                </div>

                <section class="mt-8 rounded-2xl bg-steel-950 p-6 text-white sm:p-8">
                    <h2 class="text-sm font-semibold tracking-widest text-gold-400 uppercase">How to apply</h2>
                    <p class="mt-2 text-2xl font-extrabold sm:text-3xl">Send your CV to <a href="{{ $mail }}" class="text-gold-400 underline decoration-2 underline-offset-4 break-all">info@jflsolar.ph</a></p>
                    <p class="mt-2 text-steel-200">Subject: <strong class="text-white">Sales Assistant – Your Full Name</strong></p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ $mail }}" class="inline-flex min-h-12 items-center rounded-full bg-gold-400 px-6 font-bold text-steel-950 hover:bg-gold-300">Email your CV</a>
                        <a href="tel:+639694712098" class="inline-flex min-h-12 items-center rounded-full border border-white/40 px-6 font-semibold text-white hover:bg-white/10">Questions? Call 0969 471 2098</a>
                    </div>
                </section>
                <p class="mt-6 text-lg font-medium text-gold-800 italic">“Learn from the best… learn it the right way!”</p>
            </div>

            <aside class="min-w-0">
                <figure class="lg:sticky lg:top-28">
                    <a href="/images/hiring-sales-assistant-poster.jpg?v=2" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl shadow-lg ring-1 ring-steel-200">
                        <picture>
                            <source type="image/webp" srcset="/images/hiring-sales-assistant-540.webp?v=2 540w, /images/hiring-sales-assistant-1080.webp?v=2 1080w" sizes="(min-width: 1024px) 24rem, 100vw">
                            <img src="/images/hiring-sales-assistant-1080.jpg?v=2" srcset="/images/hiring-sales-assistant-540.jpg?v=2 540w, /images/hiring-sales-assistant-1080.jpg?v=2 1080w" sizes="(min-width: 1024px) 24rem, 100vw"
                                width="1080" height="1350" loading="lazy" decoding="async" alt="JFL Solar hiring poster: Sales Assistant, full-time in Dasmariñas, Cavite" class="h-auto w-full" />
                        </picture>
                    </a>
                    <figcaption class="mt-2 text-center text-sm text-steel-600">Tap the poster to open it full size and share it.</figcaption>
                </figure>
            </aside>
        </div>
    </x-container>
    @include('partials.page-motion')
</x-site-layout>
