@php
    use App\Support\Contact;
    use App\Support\PageText;
    use App\Support\Site;
    use App\Support\Ui;
    $channels = collect(Contact::channels($settings))->whereIn('key', ['phone', 'whatsapp', 'viber']);
@endphp
<x-site-layout :title="$tl ? 'Mga Madalas Itanong' : 'Frequently Asked Questions'" :path="$tl ? '/faq/tagalog' : '/faq'" :lang="$tl ? 'fil' : 'en-PH'" :reviews-above-footer="false"
    :description="$tl ? 'Mga sagot tungkol sa Solar PV System, laki ng sistema, Make a Quotation, pagbili ng equipment lang, bayad at pickup, delivery rates, forum, warranty, technical support at net metering sa JFL Solar.' : 'Answers about Solar PV Systems, sizing, Make a Quotation, equipment-only orders, payment and pickup, delivery rates, the forum, warranty, technical support and net metering at JFL Solar.'">
    <x-slot:head>
        @include('partials.guide-hreflang', ['en' => '/faq'])
        <script type="application/ld+json">{!! \App\Support\Faq::jsonLd($items) !!}</script>
        <style>
            .faq-item { border-bottom: 1px solid var(--color-steel-200); }
            .faq-item summary { list-style: none; cursor: pointer; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1.1rem .25rem; min-height: 3rem; font-weight: 700; font-size: 1.125rem; color: var(--color-steel-950); }
            .faq-item summary::-webkit-details-marker { display: none; }
            .faq-item summary:hover { color: var(--color-steel-700); }
            .faq-item summary:focus-visible { outline: 3px solid var(--color-gold-500); outline-offset: 2px; border-radius: 4px; }
            .faq-chev { flex: none; width: 1.25rem; height: 1.25rem; transition: transform .2s; color: var(--color-gold-800); }
            .faq-item[open] .faq-chev { transform: rotate(180deg); }
            .faq-body { padding: 0 .25rem 1.25rem; color: var(--color-steel-700); max-width: 46rem; }
            .faq-link { display: inline-flex; align-items: center; gap: .35rem; margin-top: .6rem; font-weight: 600; color: var(--color-steel-900); text-decoration: none; }
            .faq-link:hover, .faq-link:focus-visible { color: var(--color-gold-800); text-decoration: underline; }
        </style>
    </x-slot:head>
    <x-page-hero :eyebrow="$tl ? 'Tulong' : 'Help'" :title="$tl ? \App\Support\FaqTagalog::TITLE : PageText::get('faq.header.title')" :intro="$tl ? \App\Support\FaqTagalog::INTRO : PageText::get('faq.header.intro')"
        image="/images/faq-banner-1280.jpg" srcset="/images/faq-banner-640.jpg 640w, /images/faq-banner-960.jpg 960w, /images/faq-banner-1280.jpg 1280w"
        :image-alt="$tl ? 'Kumikinang na turquoise na tandang pananong sa madilim na asul na background' : 'Glowing turquoise question marks on a dark blue background'" focus="80% 50%" flip />
    <x-container class="grid gap-12 py-10 sm:py-14 lg:grid-cols-[1.25fr_1fr]">
        <div>
            @if ($tl)
                <p class="mb-4 text-sm"><a href="/lang/en?back=/faq" hreflang="en" lang="en" class="font-semibold text-steel-900 underline underline-offset-2">Read the FAQ in English</a></p>
            @else
                <p class="mb-4 text-sm"><a href="/lang/fil?back=/faq" hreflang="fil" lang="fil" class="font-semibold text-steel-900 underline underline-offset-2">Basahin ang FAQ sa Tagalog</a></p>
            @endif
        @unless ($tl)
            @php($asker = \App\Support\Members::current())
            @php($field = 'mt-1 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3 py-2.5')
            <section id="ask" aria-labelledby="ask-title" class="mb-8 rounded-[var(--radius-panel)] border border-gold-300 bg-gold-50 p-6" style="scroll-margin-top: 6rem">
                <h2 id="ask-title" class="text-2xl font-extrabold text-steel-950">Ask a question</h2>
                <p class="mt-1 text-steel-700">Type your question. If we already answered it, the answer shows up right away. If not, send it to us: we reply by email, and good questions are added to this FAQ.</p>
                @if (session('faq_sent'))
                    <p role="status" class="mt-4 rounded-[var(--radius-control)] border px-3 py-2 text-steel-900" style="border-color:#86efac;background:#f0fdf4">Thank you! Your question was sent. We will reply by email.</p>
                @endif
                <form method="post" action="/faq/ask" class="mt-4 space-y-3" novalidate>
                    @csrf
                    <div style="position: absolute; left: -9999px" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                    @if ($asker)
                        <p class="text-sm text-steel-600">Asking as <strong class="text-steel-900">{{ $asker->name }}</strong> ({{ $asker->email }})</p>
                    @else
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="block text-sm font-semibold text-steel-900">Name<input name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required class="{{ $field }}"></label>
                            <label class="block text-sm font-semibold text-steel-900">Email<input type="email" name="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" required class="{{ $field }}"></label>
                        </div>
                        @error('name', 'ask')<p class="text-sm" style="color:#b91c1c">{{ $message }}</p>@enderror
                        @error('email', 'ask')<p class="text-sm" style="color:#b91c1c">{{ $message }}</p>@enderror
                    @endif
                    <label class="block text-sm font-semibold text-steel-900">Your question<textarea name="question" rows="3" maxlength="1000" required data-faq-ask class="{{ $field }}">{{ old('question') }}</textarea></label>
                    @error('question', 'ask')<p class="text-sm" style="color:#b91c1c">{{ $message }}</p>@enderror
                    <div data-faq-match hidden class="rounded-[var(--radius-control)] border border-gold-300 bg-gold-50 p-4" aria-live="polite"></div>
                    <button type="submit" class="{{ Ui::button('primary', 'lg') }}">Send my question</button>
                </form>
            </section>
            <script>
            document.addEventListener('DOMContentLoaded', () => {
                const box = document.querySelector('[data-faq-ask]'), out = document.querySelector('[data-faq-match]');
                if (!box || !out) return;
                const stop = new Set('the a an and or of to in on for is are be it its this that with what how can do does did i my we you your our cannot will would should could from at by as about if when which who why there their they them me have has had not no yes so than then also any much many more most some very just get got please po ba ang ng mga sa na ko mo ka'.split(' '));
                const words = (t) => (t.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').match(/[a-z0-9]+/g) || []).filter((w) => w.length > 2 && !stop.has(w));
                const stem = (w) => w.replace(/(ing|ers|er|es|s)$/, '');
                const items = [...document.querySelectorAll('.faq-item')].map((d) => ({ d, q: d.querySelector('summary span').textContent, a: d.querySelector('.faq-body p').textContent,
                    qw: new Set(words(d.querySelector('summary span').textContent).map(stem)), aw: new Set(words(d.querySelector('.faq-body').textContent).map(stem)) }));
                let t;
                const run = () => {
                    const w = [...new Set(words(box.value).map(stem))];
                    if (w.length < 2) { out.hidden = true; return; }
                    const scored = items.map((it) => ({ it, s: w.reduce((n, x) => n + (it.qw.has(x) ? 2 : 0) + (it.aw.has(x) ? 1 : 0), 0) }))
                        .filter((x) => x.s >= Math.max(3, Math.ceil(w.length * 0.9))).sort((a, b) => b.s - a.s).slice(0, 3);
                    if (!scored.length) { out.hidden = true; return; }
                    out.replaceChildren();
                    const h = document.createElement('p'); h.className = 'font-bold text-steel-950'; h.textContent = 'This may answer your question:'; out.append(h);
                    scored.forEach(({ it }) => {
                        const q = document.createElement('a'); q.href = '#' + it.d.id; q.className = 'mt-3 block font-semibold text-steel-950 underline'; q.textContent = it.q;
                        q.addEventListener('click', () => { it.d.open = true; });
                        const a = document.createElement('p'); a.className = 'mt-1 text-steel-700'; a.textContent = it.a;
                        out.append(q, a);
                    });
                    out.hidden = false;
                };
                box.addEventListener('input', () => { clearTimeout(t); t = setTimeout(run, 250); });
                run();
            });
            </script>
        @endunless
        <div class="border-t border-steel-200">
            @foreach ($items as $i => $it)
                <details class="faq-item" id="q{{ $i + 1 }}" @if ($i === 0) open @endif>
                    <summary>
                        <span>{{ $it['q'] }}</span>
                        <svg class="faq-chev" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </summary>
                    <div class="faq-body">
                        <p>{{ $it['a'] }}</p>
                        @if ($it['link'])
                            <a href="{{ $it['link'][0] }}" class="faq-link">{{ $it['link'][1] }} <x-icon name="arrow" class="size-4" /></a>
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
        </div>
        <aside aria-labelledby="faq-contact" style="align-self: start" class="rounded-[var(--radius-panel)] border border-steel-200 bg-steel-50 p-6">
            <h2 id="faq-contact" class="text-xl font-bold text-steel-950">{{ $tl ? 'May tanong ka pa?' : 'Still have a question?' }}</h2>
            <p class="mt-2 text-steel-700">{{ $tl ? 'Kausapin ang team namin.' : 'Talk to our team.' }} {{ $settings->business_hours ? ($tl ? 'Bukas kami '.$settings->business_hours.'.' : 'We are open '.$settings->business_hours.'.') : '' }}</p>
            <ul class="mt-4 space-y-2">
                @foreach ($channels as $c)
                    <li>
                        <a href="{{ $c['href'] }}" @if ($c['external']) target="_blank" rel="noopener noreferrer" @endif class="flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-2 hover:bg-white">
                            <x-icon :name="$c['key'] === 'phone' ? 'phone' : 'chat'" class="size-5 text-gold-800" />
                            <span><span class="block text-sm text-steel-600">{{ $c['label'] }}</span><span class="block font-semibold tabular">{{ $c['detail'] }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <a href="{{ Site::QUOTE_HREF }}" class="{{ Ui::button('primary', 'lg', 'mt-5 w-full') }}">Inquire Now</a>
            @unless ($tl)<a href="#ask" class="{{ Ui::button('secondary', 'lg', 'mt-3 w-full') }}">Ask a question</a>@endunless
        </aside>
    </x-container>
</x-site-layout>
