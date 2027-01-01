{{-- About Us > Job Opening: current job openings at JFL Solar (Dec 2026: Solar PV Engineer, Sales Assistant, Installer Driver). --}}
@php
    $roof = fn (int $w) => '/images/home-roof2-'.$w.'.jpg';
    $dot = 'mt-2 h-2.5 w-2.5 flex-none rounded-sm bg-gold-500';
    $jobs = [
        [
            'id' => 'solar-pv-engineer',
            'title' => 'Solar PV Engineer',
            'tags' => ['Full-time', 'Hands-on site engineer', 'Field & design', '📍 Dasmariñas, Cavite'],
            'pay' => '💰 Monthly salary + meal allowance + installation incentives + attractive commissions',
            'do' => ['Make AutoCAD plans: Solar PV System layouts, single-line diagrams and as-built drawings', 'Work hands-on at installations on site, with our installer team', 'Technical support for clients and installers: troubleshooting, inverter and battery settings', 'Site surveys, system sizing and bills of materials', 'Testing and commissioning of new Solar PV Systems'],
            'want' => ['Must live in Cavite (we do not offer staff housing)', 'Must have a valid driver\'s license: motorcycle and 4-wheel, automatic and manual', 'Engineering graduate (Electrical preferred)', 'Good in AutoCAD', 'Hands-on in the field: not afraid of rooftops and tools', 'Solar PV experience is a plus — we train you', 'Honest, a team player, here for the long term'],
            'img' => 'hiring-solar-pv-engineer', 'v' => 1,
            'alt' => 'JFL Solar hiring poster: Solar PV Engineer, full-time in Dasmariñas, Cavite',
        ],
        [
            'id' => 'sales-assistant',
            'title' => 'Sales Assistant',
            'tags' => ['Full-time', '📍 Office & warehouse, Dasmariñas, Cavite'],
            'pay' => '💰 Basic monthly salary + food allowance + very attractive commission',
            'do' => ['Assist customers by phone, chat, email and walk-in', 'Prepare quotations, delivery receipts and pick-up lists', 'Process orders, payments and pickups / Lalamove deliveries', 'Keep order and inventory records up to date', 'Support the sales team and our technical staff'],
            'want' => ['Must live in Cavite (we do not offer staff housing)', 'Must have a valid driver\'s license', 'College graduate or undergraduate (business, engineering or related course)', 'Good communication skills in English and Filipino', 'Computer literate (Google Sheets / MS Office, email)', 'Organized, honest and customer-friendly', 'Knowledge of Solar PV Systems is a plus — we train you', 'Basic knowledge of AI tools (e.g. ChatGPT) is a plus'],
            'img' => 'hiring-sales-assistant', 'v' => 2,
            'alt' => 'JFL Solar hiring poster: Sales Assistant, full-time in Dasmariñas, Cavite',
        ],
        [
            'id' => 'installer-driver',
            'title' => 'Installer Driver',
            'tags' => ['Full-time', 'Installations & driving', '📍 Dasmariñas, Cavite'],
            'pay' => '💰 Monthly salary + meal allowance + installation incentives',
            'do' => ['Install Solar PV Systems on site with our team: solar panels, mounting rails, inverters, batteries and wiring', 'Drive the company vehicle: deliver materials and bring the team to installation sites', 'Load, unload and take care of our tools and materials', 'Help with maintenance, troubleshooting and after-sales service visits', 'Keep every job site clean and safe'],
            'want' => ['Must live in Cavite (we do not offer staff housing)', 'Valid driver\'s license (4-wheel)', 'TESDA NC II, or experience in Solar PV installations', 'Not afraid of rooftops, heights and hard work', 'Careful, safe driver who knows the roads around Cavite and Metro Manila', 'Honest, a team player, here for the long term'],
            'img' => 'hiring-installer-driver', 'v' => 2,
            'alt' => 'JFL Solar hiring poster: Installer Driver, full-time in Dasmariñas, Cavite',
        ],
    ];
    $strict = 'Strictly NON-SMOKER and NO VAPING';
    $mail = fn (string $t) => 'mailto:info@jflsolar.ph?subject='.rawurlencode($t.' – Your Full Name');
@endphp
<x-site-layout title="Job Openings – Solar PV Engineer, Sales Assistant & Installer Driver" path="/job-opening" :reviews-above-footer="false"
    description="JFL Solar is hiring in Dasmariñas, Cavite: a hands-on Solar PV Engineer (AutoCAD plans, technical support, installations), a Sales Assistant and an Installer Driver (TESDA NC II or Solar PV experience). Send your CV to info@jflsolar.ph.">
    <x-page-hero eyebrow="Job Openings" title="We're hiring" intro="Join the JFL Solar team in Dasmariñas, Cavite and help families and businesses switch to Solar PV Systems, the right way."
        :image="$roof(1280)" :srcset="collect([640, 960, 1280])->map(fn ($w) => $roof($w).' '.$w.'w')->implode(', ')" imageAlt="Two JFL Solar technicians working on a rooftop Solar PV System" focus="5% 55%" />

    <x-container class="pt-10 sm:pt-12">
        <nav aria-label="Open positions" class="flex flex-wrap gap-3">
            @foreach ($jobs as $j)
                <a href="#{{ $j['id'] }}" class="inline-flex min-h-11 items-center rounded-full border border-steel-300 bg-white px-5 font-semibold text-steel-900 hover:bg-steel-50">{{ $j['title'] }}</a>
            @endforeach
        </nav>
    </x-container>

    @foreach ($jobs as $j)
        <x-container class="py-10 sm:py-14 {{ $loop->first ? '' : 'border-t border-steel-200' }}">
            <section id="{{ $j['id'] }}" aria-labelledby="{{ $j['id'] }}-title" class="scroll-mt-28">
                <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,24rem)] lg:gap-14">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold tracking-widest text-gold-800 uppercase">Now hiring</p>
                        <h2 id="{{ $j['id'] }}-title" class="mt-1 text-3xl font-extrabold text-steel-950 sm:text-4xl">{{ $j['title'] }}</h2>
                        <div class="mt-4 flex flex-wrap gap-2 text-sm font-semibold">
                            @foreach ($j['tags'] as $t)
                                <span class="rounded-full bg-steel-100 px-3 py-1.5 text-steel-800">{{ $t }}</span>
                            @endforeach
                        </div>
                        <p class="mt-5 rounded-2xl bg-gold-100 px-5 py-4 text-lg font-bold text-steel-950 sm:text-xl">{{ $j['pay'] }}</p>

                        <div class="mt-8 grid gap-6 sm:grid-cols-2">
                            <div class="rounded-2xl border border-steel-200 bg-white p-6 shadow-sm">
                                <h3 class="text-lg font-bold tracking-wide text-gold-800 uppercase">What you'll do</h3>
                                <ul class="mt-4 space-y-3 text-steel-800">
                                    @foreach ($j['do'] as $t)
                                        <li class="flex gap-3"><span class="{{ $dot }}" aria-hidden="true"></span><span>{{ $t }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="rounded-2xl border border-steel-200 bg-white p-6 shadow-sm">
                                <h3 class="text-lg font-bold tracking-wide text-gold-800 uppercase">What we're looking for</h3>
                                <p class="mt-4 flex items-center gap-3 rounded-xl px-4 py-3 font-extrabold" style="border: 2px solid #c0392b; background: #fdecea; color: #b03020"><span class="text-2xl leading-none" aria-hidden="true">🚭</span><span>{{ $strict }}</span></p>
                                <ul class="mt-4 space-y-3 text-steel-800">
                                    @foreach ($j['want'] as $t)
                                        <li class="flex gap-3"><span class="{{ $dot }}" aria-hidden="true"></span><span>{{ $t }}</span></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="mt-8 rounded-2xl bg-steel-950 p-6 text-white sm:p-8">
                            <h3 class="text-sm font-semibold tracking-widest text-gold-400 uppercase">How to apply</h3>
                            <p class="mt-2 text-2xl font-extrabold sm:text-3xl">Send your CV to <a href="{{ $mail($j['title']) }}" class="text-gold-400 underline decoration-2 underline-offset-4 break-all">info@jflsolar.ph</a></p>
                            <p class="mt-2 text-steel-200">Subject: <strong class="text-white">{{ $j['title'] }} – Your Full Name</strong></p>
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ $mail($j['title']) }}" class="inline-flex min-h-12 items-center rounded-full bg-gold-400 px-6 font-bold text-steel-950 hover:bg-gold-300">Email your CV</a>
                                <a href="tel:+639694712098" class="inline-flex min-h-12 items-center rounded-full border border-white/40 px-6 font-semibold text-white hover:bg-white/10">Questions? Call 0969 471 2098</a>
                            </div>
                        </div>
                    </div>

                    <aside class="min-w-0">
                        <figure class="lg:sticky lg:top-28">
                            <a href="/images/{{ $j['img'] }}-poster.jpg?v={{ $j['v'] }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-2xl shadow-lg ring-1 ring-steel-200">
                                <picture>
                                    <source type="image/webp" srcset="/images/{{ $j['img'] }}-540.webp?v={{ $j['v'] }} 540w, /images/{{ $j['img'] }}-1080.webp?v={{ $j['v'] }} 1080w" sizes="(min-width: 1024px) 24rem, 100vw">
                                    <img src="/images/{{ $j['img'] }}-1080.jpg?v={{ $j['v'] }}" srcset="/images/{{ $j['img'] }}-540.jpg?v={{ $j['v'] }} 540w, /images/{{ $j['img'] }}-1080.jpg?v={{ $j['v'] }} 1080w" sizes="(min-width: 1024px) 24rem, 100vw"
                                        width="1080" height="1350" loading="lazy" decoding="async" alt="{{ $j['alt'] }}" class="h-auto w-full" />
                                </picture>
                            </a>
                            <figcaption class="mt-2 text-center text-sm text-steel-600">Tap the poster to open it full size and share it.</figcaption>
                        </figure>
                    </aside>
                </div>
            </section>
        </x-container>
    @endforeach

    <x-container class="pb-12 sm:pb-16">
        <p class="text-lg font-medium text-gold-800 italic">“Learn from the best… learn it the right way!”</p>
    </x-container>
    @include('partials.page-motion')
</x-site-layout>
