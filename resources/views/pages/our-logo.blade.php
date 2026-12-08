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
        /* This page only: once the reader scrolls down, the site header (logo and menu) slides away; it comes back at the top. */
        body > header.sticky, header.sticky.top-0 { transition: transform .3s ease; }
        html.logo-read header.sticky.top-0 { transform: translateY(-110%); }
        html.logo-read .logo-story-figure { top: 1.5rem; }
        /* This page only: no site footer (it repeats the logo). */
        footer.on-dark { display: none !important; }
        @media (prefers-reduced-motion: reduce) { header.sticky.top-0 { transition: none; } }
    </style>
    <script>
        (function () {
            var on = false;
            function check() {
                var down = window.scrollY > 160;
                if (down !== on) { on = down; document.documentElement.classList.toggle('logo-read', down); }
            }
            window.addEventListener('scroll', check, { passive: true });
            check();
        })();
    </script>
    @php
        // Free photo from Unsplash (Unsplash License): an open Bible on a rock overlooking the mountains, by Simon Ray.
        $photo = fn (int $w) => 'https://images.unsplash.com/photo-1772939119764-7aac08ea201c?auto=format&fit=crop&w='.$w.'&h='.(int) round($w * 0.5625).'&crop=focalpoint&fp-x=0.45&fp-y=0.72&q=70';
    @endphp
    <x-page-hero eyebrow="About JFL Solar" title="The Heart Behind the JFL Solar Logo" intro="Why we stand out? Read..."
        :image="$photo(1280)" :srcset="collect([640, 960, 1280, 1920])->map(fn ($w) => $photo($w).' '.$w.'w')->implode(', ')" imageAlt="An open Bible resting on a rock, overlooking mountains under a blue sky" focus="50% 50%" />
    <p class="mx-auto max-w-[76rem] px-3 pt-2 text-right text-xs text-steel-500 sm:px-6 lg:px-8">Photo: <a href="https://unsplash.com/@simonbhray?utm_source=jfl_solar&amp;utm_medium=referral" target="_blank" rel="noopener" class="underline">Simon Ray</a> on <a href="https://unsplash.com/?utm_source=jfl_solar&amp;utm_medium=referral" target="_blank" rel="noopener" class="underline">Unsplash</a></p>

    <x-container class="pt-8">
        {{-- Listen: the page is read aloud by the device's own voice (Web Speech API); shown only where it is supported. --}}
        <div data-narrator hidden class="flex flex-wrap items-center gap-3 rounded-[var(--radius-panel)] p-4" style="background: #1f2a3c">
            <button type="button" data-narrate-play class="inline-flex min-h-11 items-center gap-2 rounded-full px-5 font-bold" style="background: #ffb800; color: #1f2a3c">
                <span aria-hidden="true" data-narrate-icon>▶</span> <span data-narrate-label>Listen to this page</span>
            </button>
            <button type="button" data-narrate-stop hidden class="inline-flex min-h-11 items-center gap-2 rounded-full border px-4 font-semibold text-white" style="border-color: #64748b">■ Stop</button>
            <span class="text-sm" style="color: #cbd5e1" data-narrate-status>Narrated by your device’s voice</span>
        </div>
    </x-container>
    <style>
        .narrating { background: #fff4d9 !important; box-shadow: 0 0 0 4px #fff4d9; border-radius: .5rem; transition: background .3s; }
    </style>
    <script>
        (function () {
            var box = document.querySelector('[data-narrator]');
            if (!box || !('speechSynthesis' in window)) return;
            box.hidden = false;
            var synth = window.speechSynthesis, play = box.querySelector('[data-narrate-play]'), stop = box.querySelector('[data-narrate-stop]');
            var icon = box.querySelector('[data-narrate-icon]'), label = box.querySelector('[data-narrate-label]'), status = box.querySelector('[data-narrate-status]');
            var parts = [], i = 0, state = 'idle', current = null;
            function voice() {
                var vs = synth.getVoices(), pick = null;
                ['Samantha', 'Daniel', 'Google US English', 'Google UK English Male', 'Microsoft Aria', 'Microsoft Guy'].some(function (n) { pick = vs.find(function (v) { return v.name.indexOf(n) === 0; }); return pick; });
                return pick || vs.find(function (v) { return /^en(-|_)(US|GB|PH|AU)/i.test(v.lang); }) || vs.find(function (v) { return /^en/i.test(v.lang); }) || null;
            }
            function collect() {
                parts = [];
                var h1 = document.querySelector('h1');
                if (h1) parts.push({ el: h1, text: h1.textContent + '. Why we stand out? Read.' });
                document.querySelectorAll('.logo-story article p, .logo-story article h2').forEach(function (el) {
                    var t = el.textContent.replace(/[\u{1F300}-\u{1FAFF}\u2600-\u27BF]/gu, '').replace(/\(KJV\)|\(NKJV\)/g, '').replace(/\s+/g, ' ').trim();
                    if (t) parts.push({ el: el.closest('blockquote') || el, text: t });
                });
            }
            function mark(el) {
                if (current) current.classList.remove('narrating');
                current = el; if (!el) return;
                el.classList.add('narrating');
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            function next() {
                if (state !== 'playing') return;
                if (i >= parts.length) { reset(); status.textContent = 'Finished. Thank you for listening.'; return; }
                var p = parts[i], u = new SpeechSynthesisUtterance(p.text), v = voice();
                if (v) { u.voice = v; u.lang = v.lang; } else { u.lang = 'en-US'; }
                u.rate = 0.95; u.pitch = 1;
                u.onend = function () { i++; next(); };
                u.onerror = function () { i++; next(); };
                mark(p.el); synth.speak(u);
            }
            function reset() { synth.cancel(); state = 'idle'; i = 0; mark(null); icon.textContent = '▶'; label.textContent = 'Listen to this page'; stop.hidden = true; }
            play.addEventListener('click', function () {
                if (state === 'idle') { collect(); state = 'playing'; i = 0; icon.textContent = '❚❚'; label.textContent = 'Pause'; stop.hidden = false; status.textContent = 'Reading…'; synth.cancel(); next(); }
                else if (state === 'playing') { state = 'paused'; synth.pause(); icon.textContent = '▶'; label.textContent = 'Resume'; status.textContent = 'Paused'; }
                else { state = 'playing'; synth.resume(); icon.textContent = '❚❚'; label.textContent = 'Pause'; status.textContent = 'Reading…'; if (!synth.speaking) next(); }
            });
            stop.addEventListener('click', function () { reset(); status.textContent = 'Stopped'; });
            if (synth.onvoiceschanged !== undefined) synth.onvoiceschanged = function () {};
            window.addEventListener('pagehide', function () { synth.cancel(); });
        })();
    </script>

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

                <h2 class="mt-10 text-2xl font-bold text-steel-950">The Sun: pointing to its Maker</h2>
                <p class="mt-3">Every solar PV system we design and every solar panel we supply works because of one thing: light. The sun rises every morning without fail, faithful and free, giving energy to everyone under heaven. Yet the sun is only a creation. It points beyond itself to the One who made it and who called light out of darkness in the very beginning.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Psalm 19:1 (KJV)</p>
                    <p class="mt-1">"The heavens declare the glory of God; and the firmament sheweth his handywork."</p>
                </blockquote>
                <p class="mt-4">Scripture even calls the coming Messiah the "Sun of righteousness", and Jesus Himself said that He is the light of the world. The light we harness for homes and businesses is a daily reminder of the greater Light that drives away the darkness of the heart.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Malachi 4:2 (KJV)</p>
                    <p class="mt-1">"But unto you that fear my name shall the Sun of righteousness arise with healing in his wings."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">John 8:12 (KJV)</p>
                    <p class="mt-1">"I am the light of the world: he that followeth me shall not walk in darkness, but shall have the light of life."</p>
                </blockquote>

                <h2 class="mt-10 text-2xl font-bold text-steel-950">The Cross</h2>
                <p class="mt-3">At the center of our logo stands the Cross, a reminder of God’s greatest love for mankind. It represents the sacrifice of His only begotten Son, through whose blood we are redeemed and by whose stripes we are healed. Because of this finished work, no further sacrifice is needed; we operate from a place of grace.</p>
                <p class="mt-4">The Cross is not a decoration; it is the center because it is the center of everything. There, the sinless Son of God took upon Himself the punishment that we deserved. He was wounded so that we could be made whole.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Isaiah 53:5 (KJV)</p>
                    <p class="mt-1">"But he was wounded for our transgressions, he was bruised for our iniquities: the chastisement of our peace was upon him; and with his stripes we are healed."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Ephesians 1:7 (KJV)</p>
                    <p class="mt-1">"In whom we have redemption through his blood, the forgiveness of sins, according to the riches of his grace."</p>
                </blockquote>
                <p class="mt-4">On the Cross, Jesus cried out, "It is finished." Nothing can be added to what He accomplished. One sacrifice, offered once, for all time. That is why we do not work to earn God’s favor; we work because we have already received it.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">John 19:30 (KJV)</p>
                    <p class="mt-1">"When Jesus therefore had received the vinegar, he said, It is finished: and he bowed his head, and gave up the ghost."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Hebrews 10:12, 14 (KJV)</p>
                    <p class="mt-1">"But this man, after he had offered one sacrifice for sins for ever, sat down on the right hand of God... For by one offering he hath perfected for ever them that are sanctified."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Ephesians 2:8-9 (KJV)</p>
                    <p class="mt-1">"For by grace are ye saved through faith; and that not of yourselves: it is the gift of God: Not of works, lest any man should boast."</p>
                </blockquote>

                <h2 class="mt-10 text-2xl font-bold text-steel-950">If you look at the design's intricate details</h2>
                <div class="mt-4 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                    <p><strong class="text-steel-950">The "I" at the top:</strong> Tilt your head to the left, and you’ll see it. This represents me, JF (Jon Frank) Legaspi - a reminder that I am saved by the mercy and grace of the Father.</p>
                    <p class="mt-3">The "I" sits small, at the top, next to the Cross and beneath the sun. It is a picture of where I stand: not at the center, but kept by His mercy. Whatever I have built, I did not save myself. The life I now live, I live by faith in the One who loved me first.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Titus 3:5 (KJV)</p>
                    <p class="mt-1">"Not by works of righteousness which we have done, but according to his mercy he saved us, by the washing of regeneration, and renewing of the Holy Ghost."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Galatians 2:20 (KJV)</p>
                    <p class="mt-1">"I am crucified with Christ: nevertheless I live; yet not I, but Christ liveth in me: and the life which I now live in the flesh I live by the faith of the Son of God, who loved me, and gave himself for me."</p>
                </blockquote>
                </div>
                <div class="mt-4 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5">
                    <p><strong class="text-steel-950">The "J", "F", and "C":</strong> Following the curves of the design, the letters of my name emerge, intertwined with the "C" for Christ.</p>
                    <p class="mt-3">My name is not drawn apart from Christ; it is woven into Him. Just as a branch cannot bear fruit on its own but only while it stays joined to the vine, my life and this company draw their strength from remaining in Him.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">John 15:5 (NKJV)</p>
                    <p class="mt-1">Jesus says: "I am the vine, you are the branches. He who abides in Me, and I in him, bears much fruit; for without Me you can do nothing."</p>
                </blockquote>
                </div>

                <h2 class="mt-10 text-2xl font-bold text-steel-950">The Bottom Line</h2>
                <p class="mt-3">This logo is a testimony. It signifies that without Christ, I can do nothing. JFL Solar isn't just a business; it is a work built on faith.</p>
                <p class="mt-4 rounded-[var(--radius-panel)] p-5 font-semibold text-steel-950" style="background: #fff4d9; border: 2px solid #f6d58a">It's not just a business, it's an advocacy driven by passion for my country. The only thing I can contribute, actions that I have absolute control within my zone.</p>
                <p class="mt-4">A work built on faith means we commit our plans to the Lord before we commit them to paper. It means we serve our clients as if we were serving Him: honestly, carefully and wholeheartedly. When we say <strong>"Sagot ka namin!"</strong>, it comes from the same heart: we carry one another’s burdens, from installation and commissioning to troubleshooting, because that is how Christ has cared for us.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Psalm 127:1 (KJV)</p>
                    <p class="mt-1">"Except the LORD build the house, they labour in vain that build it."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Proverbs 16:3 (KJV)</p>
                    <p class="mt-1">"Commit thy works unto the LORD, and thy thoughts shall be established."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Colossians 3:23 (KJV)</p>
                    <p class="mt-1">"And whatsoever ye do, do it heartily, as to the Lord, and not unto men."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Galatians 6:2 (KJV)</p>
                    <p class="mt-1">"Bear ye one another's burdens, and so fulfil the law of Christ."</p>
                </blockquote>

                <h2 class="mt-10 text-2xl font-bold text-steel-950">Let your light shine</h2>
                <p class="mt-3">We help people harness the light of the sun. Our prayer is that, through our work, people will also see a greater light: the love of God shown in Jesus Christ. Every rooftop we power is an opportunity to let that light shine.</p>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Matthew 5:16 (KJV)</p>
                    <p class="mt-1">"Let your light so shine before men, that they may see your good works, and glorify your Father which is in heaven."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" class="mt-4">
                    <p class="font-semibold text-steel-950">Philippians 4:13 (KJV)</p>
                    <p class="mt-1">"I can do all things through Christ which strengtheneth me."</p>
                </blockquote>

                <h2 class="mt-10 text-2xl font-bold text-steel-950">God’s love for you</h2>
                <p class="mt-3">The same love that stands at the center of our logo is offered to you. It is not earned; it is received by faith.</p>
                <div class="mt-4" style="display: grid; gap: 1rem">
                <blockquote style="{{ $verse }}" >
                    <p class="font-semibold text-steel-950">John 3:16</p>
                    <p class="mt-1">"For God so loved the world that he gave his one and only Son, that whoever believes in him shall not perish but have eternal life."</p>
                </blockquote>
                <blockquote style="{{ $verse }}" >
                    <p class="font-semibold text-steel-950">John 1:1, 14</p>
                    <p class="mt-1">"In the beginning was the Word, and the Word was with God, and the Word was God... And the Word became flesh and dwelt among us".</p>
                </blockquote>
                <blockquote style="{{ $verse }}" >
                    <p class="font-semibold text-steel-950">Romans 10:9 (KJV)</p>
                    <p class="mt-1">"That if thou shalt confess with thy mouth the Lord Jesus, and shalt believe in thine heart that God hath raised him from the dead, thou shalt be saved."</p>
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
