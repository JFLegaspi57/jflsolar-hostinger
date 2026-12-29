@php
    use App\Support\Pricing;
    use App\Support\Ui;
    $input = 'min-h-12 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3.5 text-base text-steel-950 placeholder:text-steel-600 focus:border-steel-900 aria-[invalid=true]:border-danger-700 aria-[invalid=true]:bg-danger-50/40';
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6 sm:p-8';
    $err = fn ($k) => $errors->first($k) ?: null;
@endphp
<x-site-layout title="Your account" path="/account" :noindex="true" :reviews-above-footer="false">
    @php
        $bannerUrl = \App\Support\Members::bannerUrl($member);
        $bannerY = \App\Support\Members::bannerY($member);
        $bannerPreset = \App\Support\Members::bannerPreset($member);
        $avatar = \App\Support\Members::photoUrl($member);
    @endphp
    {{-- Cover photo (banner), like on Facebook: each member puts any picture they want, or one of ours, and moves it up or down.
         The editor is a <details> panel, so it works without JavaScript; the script adds a live preview and drag to reposition. --}}
    <style>
        .acct-cover { position: relative; height: clamp(9.5rem, 26vw, 20rem); overflow: hidden; background: #1f2a3c; border-radius: 0 0 var(--radius-panel) var(--radius-panel); }
        .acct-cover img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        .acct-cover::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, rgba(15, 23, 42, 0) 55%, rgba(15, 23, 42, .35)); pointer-events: none; }
        .acct-cover-edit-wrap { position: relative; }
        .acct-cover-edit { position: absolute; right: .75rem; top: -3.4rem; z-index: 2; display: inline-flex; align-items: center; gap: .45rem; min-height: 2.75rem; padding: 0 .9rem; border-radius: 9999px; background: rgba(255, 255, 255, .94); color: #0b2545; font-weight: 700; font-size: .9rem; cursor: pointer; list-style: none; box-shadow: 0 4px 14px rgba(15, 23, 42, .25); }
        .acct-cover-edit::-webkit-details-marker { display: none; }
        .acct-cover-edit:hover, .acct-cover-edit:focus-visible { background: #fff; outline: 3px solid #ffb004; outline-offset: 2px; }
        .acct-cover-panel { margin-top: 1rem; padding: 1.25rem; border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; box-shadow: 0 12px 30px -12px rgba(15, 23, 42, .25); }
        .acct-cover-preview { position: relative; height: clamp(7rem, 20vw, 13rem); overflow: hidden; border-radius: var(--radius-control); background: #1f2a3c; cursor: grab; touch-action: none; user-select: none; }
        .acct-cover-preview.is-dragging { cursor: grabbing; }
        .acct-cover-preview img { width: 100%; height: 100%; object-fit: cover; pointer-events: none; }
        .acct-cover-hint { position: absolute; left: 50%; bottom: .6rem; transform: translateX(-50%); padding: .2rem .7rem; border-radius: 9999px; background: rgba(15, 23, 42, .65); color: #fff; font-size: .8rem; white-space: nowrap; pointer-events: none; }
        .acct-presets { display: grid; grid-template-columns: repeat(auto-fill, minmax(7.5rem, 1fr)); gap: .6rem; }
        .acct-presets label { position: relative; display: block; cursor: pointer; border-radius: var(--radius-control); overflow: hidden; border: 2px solid transparent; }
        .acct-presets img { display: block; width: 100%; aspect-ratio: 16 / 7; object-fit: cover; }
        .acct-presets span { display: block; padding: .3rem .45rem; font-size: .78rem; line-height: 1.25; color: var(--color-steel-800); background: var(--color-steel-50); }
        .acct-presets input { position: absolute; opacity: 0; }
        .acct-presets input:checked + img { box-shadow: inset 0 0 0 3px #ffb004; }
        .acct-presets label:has(input:checked) { border-color: #ffb004; }
        .acct-presets label:has(input:focus-visible) { outline: 3px solid #0b2545; outline-offset: 2px; }
        .acct-who { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-top: -2.75rem; padding: 0 .75rem; position: relative; z-index: 1; }
        details[open] + .acct-who { margin-top: 1.5rem; }
        .acct-avatar { width: 6rem; height: 6rem; border-radius: 9999px; border: 4px solid #fff; background: var(--color-steel-100); object-fit: cover; box-shadow: 0 4px 14px rgba(15, 23, 42, .2); display: inline-flex; align-items: center; justify-content: center; color: var(--color-steel-600); flex-shrink: 0; }
        .acct-page { padding-top: 1rem; padding-bottom: 2.5rem; }
        .acct-pb, .acct-name { padding-bottom: .25rem; }
        .acct-hello { font-size: clamp(1.15rem, 1rem + .8vw, 1.4rem); line-height: 1.2; }
        .acct-name > p:first-child { font-size: .75rem; }
        .acct-name > p:last-child { font-size: .9rem; }
        .acct-id { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 1rem; }
        @media (max-width: 639.98px) { .acct-id { flex-direction: column; align-items: flex-start; gap: .5rem; } .acct-name { padding-bottom: 0; } }
        @media (min-width: 640px) { .acct-id { align-items: flex-start; gap: 1.25rem; } .acct-name { padding-top: 4.4rem; } details[open] + .acct-who .acct-name { padding-top: .5rem; } .acct-page { padding-top: 1.5rem; padding-bottom: 3.5rem; } .acct-avatar { width: 8.5rem; height: 8.5rem; } .acct-who { margin-top: -3.75rem; padding: 0 1.5rem; } }
        details[open] + .acct-who .acct-avatar { box-shadow: none; }
        .acct-photo { position: relative; flex-shrink: 0; }
        .acct-photo > summary { list-style: none; cursor: pointer; display: block; position: relative; border-radius: 9999px; }
        .acct-photo > summary::-webkit-details-marker { display: none; }
        .acct-photo > summary:focus-visible { outline: 3px solid #ffb004; outline-offset: 3px; }
        .acct-photo-cam { position: absolute; right: .1rem; bottom: .35rem; width: 2.5rem; height: 2.5rem; border-radius: 9999px; background: #ffb004; color: #0b2545; display: inline-flex; align-items: center; justify-content: center; border: 3px solid #fff; box-shadow: 0 2px 8px rgba(15, 23, 42, .25); transition: transform .15s ease; }
        .acct-photo > summary:hover .acct-photo-cam { transform: scale(1.08); }
        .acct-photo-panel { position: absolute; left: 0; top: calc(100% + .6rem); z-index: 30; width: min(22rem, calc(100vw - 2rem)); padding: 1.1rem; border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; box-shadow: 0 18px 40px -12px rgba(15, 23, 42, .35); }
        .acct-photo-prev { width: 5rem; height: 5rem; border-radius: 9999px; object-fit: cover; flex-shrink: 0; background: var(--color-steel-100); color: var(--color-steel-600); display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--color-steel-200); }
        .acct-photo-prev[hidden] { display: none; }
        @media (prefers-reduced-motion: reduce) { .acct-photo-cam { transition: none; } }
    </style>
    @include('partials.job-opening-strip')
    <x-container class="acct-page">
        <div class="acct-cover">
            <img src="{{ $bannerUrl }}" alt="Your cover photo" style="object-position: 50% {{ $bannerY }}%" data-cover-img>
        </div>
        <details class="acct-cover-edit-wrap" id="cover" @if ($errors->has('banner')) open @endif>
            <summary class="acct-cover-edit"><x-icon name="camera" class="size-5" /> <span>Edit cover photo</span></summary>
            <form method="post" action="/account/banner" enctype="multipart/form-data" class="acct-cover-panel space-y-5" data-cover-form>
                @csrf
                <div>
                    <h2 class="text-xl font-bold text-steel-950">Your cover photo</h2>
                    <p class="mt-1 text-sm text-steel-600">Put any picture you like, like on Facebook: your Solar PV System, your home, your team, your family. Only you and the JFL Solar team see it.</p>
                </div>
                <div>
                    <div class="acct-cover-preview" data-cover-preview>
                        <img src="{{ $bannerUrl }}" alt="Preview of your cover photo" style="object-position: 50% {{ $bannerY }}%" data-cover-preview-img>
                        <span class="acct-cover-hint" data-cover-hint hidden>Drag the picture up or down</span>
                    </div>
                    <label for="cover-y" class="mt-3 block text-sm font-semibold text-steel-900">Move the picture up or down</label>
                    <input id="cover-y" name="banner_y" type="range" min="0" max="100" step="1" value="{{ $bannerY }}" class="w-full" style="accent-color: #ffb004" data-cover-y>
                </div>
                <div>
                    <label for="cover-file" class="mb-1 block font-semibold text-steel-950">Upload your own picture</label>
                    <input id="cover-file" name="banner" type="file" accept="image/jpeg,image/png,image/webp" @if ($errors->has('banner')) aria-invalid="true" aria-describedby="cover-file-error" @endif class="block w-full text-sm text-steel-800" data-cover-file>
                    <p class="mt-1 text-sm text-steel-600">JPEG, PNG or WebP, up to 8 MB. A wide picture looks best.</p>
                    @if ($errors->has('banner'))<p id="cover-file-error" class="mt-1 text-sm font-semibold text-danger-700">{{ $errors->first('banner') }}</p>@endif
                </div>
                <fieldset>
                    <legend class="mb-2 font-semibold text-steel-950">Or pick one of ours</legend>
                    <div class="acct-presets">
                        @if ($bannerPreset === null)
                            <label><input type="radio" name="preset" value="" checked data-cover-preset="{{ $bannerUrl }}"><img src="{{ $bannerUrl }}" alt="" loading="lazy"><span>Your photo</span></label>
                        @endif
                        @foreach (\App\Support\Members::BANNER_PRESETS as $key => [$label, $img])
                            <label><input type="radio" name="preset" value="{{ $key }}" @checked($bannerPreset === $key) data-cover-preset="{{ $img }}"><img src="{{ $img }}" alt="" loading="lazy"><span>{{ $label }}</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <div class="flex flex-wrap gap-3">
                    <button type="submit" class="{{ Ui::button('primary') }}">Save cover photo</button>
                    @if ($member->banner)
                        <button type="submit" name="banner_action" value="remove" class="{{ Ui::button('secondary') }}">Reset to default</button>
                    @endif
                </div>
            </form>
        </details>
        <div class="acct-who">
            <div class="acct-id">
                <details class="acct-photo" id="photo" @if ($err('photo')) open @endif>
                    <summary aria-label="{{ $avatar ? 'Change your profile photo' : 'Add a profile photo' }}">
                        @if ($avatar)
                            <img src="{{ $avatar }}" alt="Your profile photo" width="136" height="136" class="acct-avatar">
                        @else
                            <span class="acct-avatar"><x-icon name="user" class="size-10" /></span>
                        @endif
                        <span class="acct-photo-cam" aria-hidden="true"><x-icon name="camera" class="size-5" /></span>
                    </summary>
                    <form method="post" action="/account/photo" enctype="multipart/form-data" class="acct-photo-panel space-y-4" data-photo-form>
                        @csrf
                        <div class="flex items-center gap-4">
                            @if ($avatar)
                                <img src="{{ $avatar }}" alt="" width="80" height="80" class="acct-photo-prev" data-photo-prev>
                            @else
                                <span class="acct-photo-prev" data-photo-prev-empty><x-icon name="user" class="size-10" /></span>
                                <img src="" alt="" width="80" height="80" class="acct-photo-prev" data-photo-prev hidden>
                            @endif
                            <div class="min-w-0">
                                <h2 class="text-lg font-bold text-steel-950">{{ $avatar ? 'Change your photo' : 'Add a photo' }}</h2>
                                <p class="text-sm text-steel-600">Only you and the JFL Solar team can see it.</p>
                            </div>
                        </div>
                        <div>
                            <label for="p-photo" class="sr-only">Choose a photo</label>
                            <input id="p-photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" @if ($err('photo')) aria-invalid="true" aria-describedby="p-photo-error" @endif class="block w-full" data-photo-file>
                            <p class="mt-1 text-sm text-steel-600">JPEG, PNG or WebP, up to 8 MB.</p>
                            @if ($err('photo'))<p id="p-photo-error" class="mt-1 text-sm font-semibold text-danger-700">{{ $err('photo') }}</p>@endif
                        </div>
                        @if ($avatar)
                            <div class="flex flex-wrap items-center gap-3 text-sm">
                                <x-photo-zoom :full="\App\Support\Members::photoFullUrl($member)" :small="$avatar" alt="Your profile photo" label="View your full photo" class="font-semibold text-steel-900 underline" style="cursor: zoom-in; line-height: 1.4; border-radius: 0">View full photo</x-photo-zoom>
                                <label class="flex cursor-pointer items-center gap-2 text-steel-800"><input type="checkbox" name="remove_photo" value="1" class="size-4 rounded border-steel-500"> Remove my photo</label>
                            </div>
                        @endif
                        <button type="submit" class="{{ Ui::button('primary') }}">Save photo</button>
                    </form>
                </details>
                <div class="acct-name">
                    <p class="text-sm font-semibold tracking-wide text-steel-600 uppercase">Your account</p>
                    <h1 class="acct-hello mt-1 font-extrabold text-steel-950">Hello, {{ $member->name }}</h1>
                    <p class="mt-1 text-steel-700">{{ $member->email }}</p>
                </div>
            </div>
            <form method="post" action="/logout" class="acct-pb">@csrf<button type="submit" class="{{ Ui::button('secondary') }}">Sign out</button></form>
        </div>
        <script>
        (() => {
            const box = document.getElementById('photo');
            if (!box) return;
            const file = box.querySelector('[data-photo-file]'), prev = box.querySelector('[data-photo-prev]'), empty = box.querySelector('[data-photo-prev-empty]');
            file.addEventListener('change', () => {
                const f = file.files && file.files[0];
                if (!f) return;
                prev.src = URL.createObjectURL(f); prev.hidden = false; if (empty) empty.hidden = true;
            });
            document.addEventListener('click', (e) => { if (box.open && !box.contains(e.target)) box.open = false; });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && box.open) { box.open = false; box.querySelector('summary').focus(); } });
        })();
        </script>
        <script>
        (() => {
            const form = document.querySelector('[data-cover-form]');
            if (!form) return;
            const box = form.querySelector('[data-cover-preview]'), img = form.querySelector('[data-cover-preview-img]');
            const range = form.querySelector('[data-cover-y]'), file = form.querySelector('[data-cover-file]'), hint = form.querySelector('[data-cover-hint]');
            const setY = (y) => { y = Math.max(0, Math.min(100, Math.round(y))); range.value = y; img.style.objectPosition = '50% ' + y + '%'; };
            range.addEventListener('input', () => setY(+range.value));
            hint.hidden = false;
            // A new upload shows at once in the preview (and unticks the presets).
            file.addEventListener('change', () => {
                const f = file.files && file.files[0];
                if (!f) return;
                img.src = URL.createObjectURL(f);
                form.querySelectorAll('[data-cover-preset]').forEach((r) => { r.checked = false; });
                setY(50);
            });
            form.querySelectorAll('[data-cover-preset]').forEach((r) => r.addEventListener('change', () => {
                if (!r.checked) return;
                img.src = r.dataset.coverPreset;
                file.value = '';
                setY(50);
            }));
            // Drag the picture up or down, like repositioning a Facebook cover.
            let startY = null, startVal = 50;
            box.addEventListener('pointerdown', (e) => { startY = e.clientY; startVal = +range.value; box.setPointerCapture(e.pointerId); box.classList.add('is-dragging'); });
            box.addEventListener('pointermove', (e) => {
                if (startY === null) return;
                const ratio = img.naturalWidth ? (box.clientWidth / img.naturalWidth) * img.naturalHeight : box.clientHeight * 2;
                const extra = Math.max(1, ratio - box.clientHeight);   // how far the picture can move
                setY(startVal - ((e.clientY - startY) / extra) * 100);
            });
            const end = () => { startY = null; box.classList.remove('is-dragging'); };
            box.addEventListener('pointerup', end); box.addEventListener('pointercancel', end);
        })();
        </script>
        <div class="mt-6 space-y-4">@include('partials.account-flash')</div>
        @include('partials.account-messages')
        @include('partials.account-own-words')
        @include('partials.account-announcement')

        <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_22rem]">
            <div class="space-y-8 self-start">
            @if ($basket)
                <section id="basket" aria-labelledby="basket-h" class="{{ $card }}">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 id="basket-h" class="text-xl font-bold text-steel-950">Your Cart</h2>
                        @if ($basket['count'])<span class="text-sm text-steel-600">{{ $basket['count'] }} {{ $basket['count'] === 1 ? 'item' : 'items' }}</span>@endif
                    </div>
                    @if (! $basket['lines'])
                        <p class="mt-3 text-steel-700">Your cart is empty.</p>
                        <p class="mt-4"><a href="/products" class="{{ Ui::button('secondary') }}">Browse products</a></p>
                    @else
                        <ul class="mt-3 divide-y divide-steel-200">
                            @foreach ($basket['lines'] as $line)
                                <li class="flex items-start justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <a href="/products/{{ $line['product']->slug }}" class="font-semibold text-steel-950 underline-offset-2 hover:underline">{{ $line['product']->name }}</a>
                                        <p class="text-sm text-steel-600 tabular">{{ $line['qty'] }} {{ $line['unit'] }} × {{ Pricing::formatPhp($line['unit_price']) }}</p>
                                    </div>
                                    <span class="font-semibold text-steel-950 tabular">{{ Pricing::formatPhp($line['line_total']) }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="mt-2 flex justify-between border-t border-steel-300 pt-3 text-lg font-bold text-steel-950"><span>Total</span><span class="tabular">{{ Pricing::formatPhp($basket['total']) }}</span></p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="/checkout" class="{{ Ui::button('primary') }}">Check out</a>
                            <a href="/account/cart" class="{{ Ui::button('secondary') }}">Edit cart</a>
                        </div>
                    @endif
                </section>
            @endif

            <section id="quotations" aria-labelledby="quotations-h" class="{{ $card }}">
                <h2 id="quotations-h" class="text-xl font-bold text-steel-950">{{ \App\Support\Quotations::NAME }}</h2>
                <p class="mt-2 text-steel-700">
                    @if (($quoteCount ?? 0) > 0)
                        You have {{ $quoteCount }} {{ $quoteCount === 1 ? 'quotation' : 'quotations' }}.
                    @else
                        List the products you need, add your own items, and send it to us for a formal quotation.
                    @endif
                </p>
                <p class="mt-4"><a href="/account/quotation" class="{{ Ui::button('secondary') }}">{{ ($quoteCount ?? 0) > 0 ? 'Open your quotations' : 'Make a quotation' }}</a></p>
            </section>
            <section id="price-list" aria-labelledby="price-list-h" class="{{ $card }}">
                <h2 id="price-list-h" class="text-xl font-bold text-steel-950">Price list</h2>
                <p class="mt-2 text-steel-700">All our products with their prices and availability, in one document, updated every Sunday. Open it and download it as a PDF.</p>
                <p class="mt-4"><a href="/account/price-list" class="{{ Ui::button('secondary') }}">Open the price list</a></p>
            </section>
            <section id="course" aria-labelledby="course-h" class="{{ $card }}">
                <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">Online Course</p>
                <h2 id="course-h" class="mt-1 text-xl font-bold text-steel-950">The Fundamentals of Solar PV System</h2>
                @php $courseStarted = $courseStarted ?? (($nextStep['kind'] ?? 'start') !== 'start'); @endphp
                @include('partials.course-certificate-short', ['memberId' => $member->id])
                @include('pages.course.record', ['record' => $courseRecord ?? [], 'started' => $courseStarted, 'summaryOnly' => true])
                <p class="mt-4"><a href="/account/course" class="{{ Ui::button('primary') }}">{{ $courseStarted ? 'Open the course' : 'Start the Course' }}</a></p>
            </section>
            <section id="diy-tutorial" aria-labelledby="diy-tutorial-h" class="{{ $card }}">
                <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">Video tutorial</p>
                <h2 id="diy-tutorial-h" class="mt-1 text-xl font-bold text-steel-950">DIY Solar PV Installation</h2>
                <p class="mt-2 text-steel-700">Install a 6kW GoodWe hybrid Solar PV System step by step: mounting, DC connections, AC connections and commissioning, in five videos.</p>
                <p class="mt-4"><a href="/account/diy-tutorial" class="{{ Ui::button('secondary') }}">Watch the tutorial</a></p>
            </section>
            <section id="orders" aria-labelledby="orders-h" class="{{ $card }}">
                <h2 id="orders-h" class="text-xl font-bold text-steel-950">Your orders</h2>
                @include('pages.account.orders-list')
            </section>

            <section id="forum" aria-labelledby="forum-h" class="{{ $card }}">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h2 id="forum-h" class="text-xl font-bold text-steel-950">Forum</h2>
                    <a href="/forum/new" class="{{ Ui::button('secondary', 'sm') }}">Ask a question</a>
                </div>

                <h3 class="mt-4 text-sm font-semibold tracking-wide text-steel-600 uppercase">Latest in the forum</h3>
                @if ($forumLatest->isEmpty())
                    <p class="mt-2 text-steel-700">No questions yet. Be the first to ask!</p>
                @else
                    <ul class="mt-1 divide-y divide-steel-200">
                        @foreach ($forumLatest as $t)
                            <li class="flex flex-wrap items-baseline justify-between gap-2 py-2.5">
                                <a href="{{ $t->path() }}" class="min-w-0 font-semibold text-steel-950 underline-offset-2 hover:underline">{{ $t->title }}</a>
                                <span class="text-sm text-steel-600">{{ $t->replies_count }} {{ $t->replies_count === 1 ? 'reply' : 'replies' }} · {{ $t->last_post_at?->timezone('Asia/Manila')->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-2"><a href="/forum" class="text-sm font-semibold underline">See all questions</a></p>
                @endif

                <h3 class="mt-6 text-sm font-semibold tracking-wide text-steel-600 uppercase">Your recent posts</h3>
                @if ($forumMine->isEmpty())
                    <p class="mt-2 text-steel-700">You haven’t posted yet.</p>
                @else
                    <ul class="mt-1 divide-y divide-steel-200">
                        @foreach ($forumMine as $p)
                            <li class="py-2.5">
                                <p class="flex flex-wrap items-baseline justify-between gap-2">
                                    <a href="{{ $p->topic->path() }}#post-{{ $p->id }}" class="min-w-0 font-semibold text-steel-950 underline-offset-2 hover:underline">{{ $p->is_opening ? 'Asked:' : 'Replied in:' }} {{ $p->topic->title }}</a>
                                    <span class="text-sm text-steel-600">{{ $p->created_at->timezone('Asia/Manila')->format('M j, g:i A') }}</span>
                                </p>
                                <p class="mt-0.5 text-sm text-steel-700">{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $p->body), 120) }}</p>
                                @if ($p->status === 'pending')<p class="mt-1"><span class="rounded-full bg-warn-50 px-2 text-xs font-semibold text-warn-800">Waiting for approval</span></p>@endif
                                @if ($p->status === 'hidden')<p class="mt-1"><span class="rounded-full bg-danger-50 px-2 text-xs font-semibold text-danger-700">Hidden by our team</span></p>@endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
            </div>

            <div class="space-y-8">
                <section id="profile" aria-labelledby="profile-h" class="{{ $card }}">
                    <h2 id="profile-h" class="text-xl font-bold text-steel-950">Profile</h2>
                    <p class="mt-1 text-sm text-steel-600">Only you and the JFL Solar team can see your photo and links. To change your photo, tap your picture at the top of this page.</p>
                    <form method="post" action="/account/profile" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf
                        @foreach (\App\Support\Members::SOCIALS as $field => [$label, , $pattern])
                            @php $icon = ['facebook_url' => 'facebook', 'youtube_url' => 'youtube', 'instagram_url' => 'instagram', 'tiktok_url' => 'tiktok'][$field]; @endphp
                            <x-form-field :id="'p-'.$field" :label="$label" :error="$err($field)">
                                <div class="relative">
                                    <span class="absolute text-steel-600" style="left: .75rem; top: 50%; transform: translateY(-50%); pointer-events: none"><x-icon :name="$icon" class="size-5" /></span>
                                    <input id="p-{{ $field }}" name="{{ $field }}" type="text" inputmode="url" autocomplete="url" spellcheck="false" maxlength="300"
                                        value="{{ old($field, $member->{$field}) }}" placeholder="{{ sprintf($pattern, 'yourname') }}" style="padding-left: 2.6rem"
                                        @if ($err($field)) aria-invalid="true" aria-describedby="p-{{ $field }}-error" @endif class="{{ $input }}">
                                </div>
                            </x-form-field>
                        @endforeach
                        <p class="text-sm text-steel-600">Paste the link to your page, or just type @yourname.</p>
                        <button type="submit" class="{{ Ui::button('primary') }}">Save profile</button>
                    </form>
                </section>

                <section id="details" aria-labelledby="details-h" class="{{ $card }}">
                    <h2 id="details-h" class="text-xl font-bold text-steel-950">Your details</h2>
                    <form method="post" action="/account" class="mt-4 space-y-4">
                        @csrf
                        <x-form-field id="a-name" label="Name" :error="$err('name')">
                            <input id="a-name" name="name" type="text" autocomplete="name" value="{{ old('name', $member->name) }}" maxlength="100" required @if ($err('name')) aria-invalid="true" aria-describedby="a-name-error" @endif class="{{ $input }}">
                        </x-form-field>
                        <x-form-field id="a-phone" label="Mobile or phone" :error="$err('phone')">
                            <input id="a-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ old('phone', $member->phone) }}" maxlength="30" @if ($err('phone')) aria-invalid="true" aria-describedby="a-phone-error" @endif class="{{ $input }} tabular">
                        </x-form-field>
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox" name="newsletter" value="1" @checked($subscribed) class="mt-1 size-5 shrink-0 rounded border-steel-500">
                            <span class="text-steel-800">Email me JFL Solar promos and news</span>
                        </label>
                        <button type="submit" class="{{ Ui::button('primary') }}">Save details</button>
                    </form>
                </section>

                <section id="email" aria-labelledby="email-h" class="{{ $card }}">
                    <h2 id="email-h" class="text-xl font-bold text-steel-950">Change email</h2>
                    <p class="mt-2 text-steel-700">Your account email is <strong class="text-steel-950">{{ $member->email }}</strong>. We send your password reset links, order updates and newsletters there.</p>
                    @if ($pendingEmail = \App\Support\EmailChange::pending($member->id))
                        <p class="mt-2 text-sm text-steel-700">Waiting for you to confirm <strong>{{ $pendingEmail }}</strong>: open the link we emailed there.</p>
                    @endif
                    <form method="post" action="/account/email" class="mt-4 space-y-4">
                        @csrf
                        <x-form-field id="a-email" label="New email address" hint="We email a confirmation link to the new address. Your email changes only after you open it." :error="$err('email')">
                            <input id="a-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" maxlength="190" required aria-describedby="a-email-hint{{ $err('email') ? ' a-email-error' : '' }}" @if ($err('email')) aria-invalid="true" @endif class="{{ $input }}">
                        </x-form-field>
                        <button type="submit" class="{{ Ui::button('primary') }}">Send confirmation link</button>
                    </form>
                </section>

                <section id="password" aria-labelledby="password-h" class="{{ $card }}">
                    <h2 id="password-h" class="text-xl font-bold text-steel-950">Change password</h2>
                    <form method="post" action="/account/password" class="mt-4 space-y-4">
                        @csrf
                        <x-form-field id="a-current" label="Current password" :error="$err('current_password')">
                            <input id="a-current" name="current_password" type="password" autocomplete="current-password" maxlength="200" required @if ($err('current_password')) aria-invalid="true" aria-describedby="a-current-error" @endif class="{{ $input }}">
                        </x-form-field>
                        <x-form-field id="a-new" label="New password" hint="At least 10 characters." :error="$err('password')">
                            <input id="a-new" name="password" type="password" autocomplete="new-password" maxlength="200" required aria-describedby="a-new-hint{{ $err('password') ? ' a-new-error' : '' }}" @if ($err('password')) aria-invalid="true" @endif class="{{ $input }}">
                        </x-form-field>
                        <x-form-field id="a-new2" label="Type it again">
                            <input id="a-new2" name="password_confirmation" type="password" autocomplete="new-password" maxlength="200" required class="{{ $input }}">
                        </x-form-field>
                        <button type="submit" class="{{ Ui::button('secondary') }}">Change password</button>
                    </form>
                </section>

                <section id="delete" aria-labelledby="delete-h" class="{{ $card }}">
                    <h2 id="delete-h" class="text-xl font-bold text-steel-950">Delete account</h2>
                    <p class="mt-2 text-sm text-steel-700">Your account and details are deleted and you leave our promo list. Orders stay in our sales records; forum posts stay, shown as “Former member”. This can’t be undone.</p>
                    <form method="post" action="/account/delete" class="mt-4 space-y-4">
                        @csrf
                        <x-form-field id="a-del" label="Your password" :error="$err('delete_password')">
                            <input id="a-del" name="password" type="password" autocomplete="current-password" maxlength="200" required @if ($err('delete_password')) aria-invalid="true" aria-describedby="a-del-error" @endif class="{{ $input }}">
                        </x-form-field>
                        <button type="submit" class="{{ Ui::button('secondary') }}">Delete my account</button>
                    </form>
                </section>
            </div>
        </div>
    </x-container>
</x-site-layout>
