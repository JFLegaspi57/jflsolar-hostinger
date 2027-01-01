@php
    use App\Support\Blog;
    use App\Support\Site;
    use App\Support\Ui;
    // English post, or its Filipino version at /blog/{slug}/tagalog (same photos, reactions and comments).
    $tagalog = $tagalog ?? false;
    $tl = $tl ?? null;
    $title = $tagalog ? $tl['title'] : $post->title;
    $text = $tagalog ? $tl['body'] : (string) $post->body;
    $excerpt = $tagalog ? $tl['excerpt'] : $post->excerpt;
    // The first video link in the post plays beside the post (above reactions & comments) on wide
    // screens, and under the date on phones; it is taken out of the text so it does not show twice.
    $video = null;
    $bodyLines = preg_split('/\R/', $text);
    foreach ($bodyLines as $i => $l) {
        if ($embed = \App\Support\VideoEmbed::fromLine($l)) {
            $video = $embed + ['line' => trim($l)];
            unset($bodyLines[$i]);
            $text = implode("\n", $bodyLines);
            break;
        }
    }
    $enPath = '/blog/'.$post->slug;
    $pagePath = $tagalog ? $enPath.'/tagalog' : $enPath;
    $description = $excerpt ?: \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $text), 155);
    // The cover (thumbnail) is the banner at the top; all photos, cover first, are in the gallery and the pop-up viewer.
    $more = collect([$post->cover])->filter()->concat($post->photos->reject(fn ($m) => $post->cover && $m->id === $post->cover->id))->values();
    // A draft is seen only by signed-in staff (preview): its pictures come from the staff media route,
    // because the public /media route serves only published records' pictures.
    $am = $post->status !== 'published';
    $viewer = $more->map(fn ($m) => ['src' => $m->url($m->bestWidth(1280), $am), 'alt' => $m->alt, 'caption' => (string) $m->caption])->all();
    $offset = 0;
    // Visitors who are not signed in: a teaser of about 75 words from the opening paragraphs (headings and lists skipped),
    // so even a post that opens with a short paragraph shows enough to pull the reader in; no photo gallery.
    $fullAccess = $fullAccess ?? true;
    $preview = null;
    if (! $fullAccess) {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $text)), fn ($l) => $l !== ''));
        $kept = []; $words = 0;
        foreach ($lines as $l) {
            if (str_starts_with($l, '## ') || str_starts_with($l, '- ') || str_starts_with($l, '[')) {
                continue;
            }
            $n = str_word_count(strip_tags($l));
            if ($words + $n > 75) {
                $kept[] = \Illuminate\Support\Str::words($l, max(15, 75 - $words), '…');
                break;
            }
            $kept[] = $l; $words += $n;
            if ($words >= 75) {
                break;
            }
        }
        $preview = implode("\n", $kept);
        $lockedPhotos = $more->count();
        $more = collect();
        $viewer = [];
    }
    $nextPath = rawurlencode($pagePath);
    $heroFocus = $post->cover ? Blog::focus($post->cover) : null;
    $jsonLd = [
        '@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $title, 'inLanguage' => $tagalog ? 'fil' : 'en', 'description' => $description,
        'datePublished' => $post->published_at?->toAtomString(), 'dateModified' => $post->updated_at?->toAtomString(),
        'author' => Blog::author($post) === Blog::AUTHOR ? ['@type' => 'Person', 'name' => Blog::AUTHOR] : ['@type' => 'Organization', 'name' => Site::NAME], 'publisher' => ['@type' => 'Organization', 'name' => Site::NAME],
        'mainEntityOfPage' => Site::url($pagePath),
    ];
@endphp
<x-site-layout :title="$title" :path="$pagePath" :description="$description" :noindex="$post->is_sample || $post->status !== 'published'" :reviews-above-footer="false" :lang="$tagalog ? 'fil' : 'en-PH'" :share-image="$post->cover">
    <x-slot:head>
        @if ($tl)@include('partials.guide-hreflang', ['en' => $enPath])@endif
        <style>
            /* Photos: no right-click "Save image", dragging or long-press saving (a deterrent; screenshots cannot be blocked). */
            .bp-photo { -webkit-touch-callout: none; -webkit-user-select: none; user-select: none; }
            .bp-shield { position: absolute; inset: 0; }
            .bp-open { cursor: zoom-in; }
            .bp-viewer { max-width: none; max-height: none; width: 100%; height: 100%; margin: 0; padding: 0; border: 0; background: transparent; color: #fff; }
            .bp-viewer::backdrop { background: rgb(10 14 20 / .92); }
            .bp-viewer[open] { display: flex; flex-direction: column; align-items: center; justify-content: center; }
            .bp-stage { position: relative; display: flex; max-width: min(92vw, 60rem); }
            .bp-stage img { max-width: 100%; max-height: 80vh; width: auto; height: auto; border-radius: .5rem; }
            .bp-bar { display: flex; align-items: center; justify-content: center; gap: .75rem; margin-top: 1rem; padding: 0 1rem; text-align: center; }
            .bp-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 2.9rem; min-height: 2.9rem; padding: 0 .9rem; border: 1px solid rgb(255 255 255 / .45); border-radius: 999px; background: rgb(255 255 255 / .08); color: #fff; font-weight: 700; cursor: pointer; }
            .bp-btn:hover, .bp-btn:focus-visible { background: rgb(255 255 255 / .2); }
            .bp-close { position: fixed; top: 1rem; right: 1rem; }
            /* "More from the blog" under Reactions & comments: every other post, so readers can keep browsing. */
            .bp-more { margin-top: 2rem; border-top: 1px solid var(--color-steel-200); padding-top: 1.5rem; }
            .bp-more-link { display: flex; align-items: center; gap: .75rem; padding: .5rem; border-radius: .75rem; text-decoration: none; }
            .bp-more-link:hover, .bp-more-link:focus-visible { background: var(--color-steel-50, #f5f7fa); }
            .bp-more-thumb { flex: 0 0 4.5rem; width: 4.5rem; height: 3.25rem; overflow: hidden; border-radius: .5rem; background: var(--color-steel-100, #eef1f5); }
            .bp-more-title { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; font-size: .9rem; font-weight: 700; line-height: 1.3; color: var(--color-steel-950); }
            .bp-more-link:hover .bp-more-title { text-decoration: underline; }
            .bp-soon-thumb { display: grid; place-items: center; width: 100%; height: 100%; background: var(--color-steel-900); color: var(--color-gold-400); font-size: .65rem; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; text-align: center; line-height: 1.1; }
            /* Post + comments side by side on wide screens; comments below the post on phones. */
            .bp-layout { display: grid; gap: 2.5rem; }
            @media (min-width: 1024px) {
                .bp-layout { grid-template-columns: minmax(0, 1fr) 22rem; align-items: start; }
                .bp-aside { position: static; align-self: stretch; }
                .bp-video-inline { display: none; }
                /* "More from the blog" and "Upcoming posts" float along while scrolling the post (no scroll bar of their own):
                   when the lists are taller than the screen they scroll with the page until their end shows, then stay put. */
                .bp-side-sticky { position: sticky; top: 6rem; background: #fff; }
            }
            @media (max-width: 1023.98px) {
                .bp-video-side { display: none; }
                .bp-comment-list { max-height: 26rem; overflow-y: auto; padding-right: .25rem; }
            }
            .bp-panel { border: 1px solid var(--color-steel-200); border-radius: var(--radius-panel); background: #fff; padding: 1.25rem; }
            .bp-reactions { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .75rem; }
            .bp-react { display: inline-flex; align-items: center; gap: .3rem; min-height: 2.75rem; padding: 0 .85rem; border: 1px solid var(--color-steel-300); border-radius: 999px; background: #fff; font-weight: 600; color: var(--color-steel-900); cursor: pointer; }
            .bp-react:hover { border-color: var(--color-steel-900); }
            .bp-react[aria-pressed="true"] { border-color: var(--color-gold-500); background: var(--color-gold-50, #fff8e6); box-shadow: inset 0 0 0 1px var(--color-gold-500); }
            .bp-flash { margin-top: 1rem; border-radius: var(--radius-control); background: var(--color-ok-50); padding: .6rem .75rem; font-size: .9rem; font-weight: 600; color: var(--color-ok-700); }
            .bp-comment-list { margin-top: 1rem; border-top: 1px solid var(--color-steel-200); padding-top: 1rem; display: grid; gap: 1rem; }
            .bp-comment { display: flex; gap: .65rem; }
            .bp-avatar { flex: none; display: grid; place-items: center; width: 2.25rem; height: 2.25rem; overflow: hidden; border-radius: 999px; background: var(--color-steel-900); color: var(--color-gold-400); font-weight: 800; }
            .bp-avatar img { width: 100%; height: 100%; object-fit: cover; }
            .bp-body { margin-top: .15rem; white-space: pre-line; overflow-wrap: anywhere; color: var(--color-steel-800); }
            .bp-waiting { margin-top: .2rem; display: inline-block; border-radius: 999px; background: var(--color-warn-50); padding: 0 .5rem; font-size: .75rem; font-weight: 600; color: var(--color-warn-800); }
            .bp-form { margin-top: 1.25rem; border-top: 1px solid var(--color-steel-200); padding-top: 1rem; }
            .bp-form textarea { margin-top: .4rem; width: 100%; min-height: 6rem; border: 1px solid var(--color-steel-500); border-radius: var(--radius-control); padding: .6rem .75rem; font-size: 1rem; color: var(--color-steel-950); }
            .bp-form textarea[aria-invalid="true"] { border-color: var(--color-danger-700); }
            .bp-trap { position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden; }
            .bp-signin { margin-top: 1.25rem; border-top: 1px solid var(--color-steel-200); padding-top: 1rem; font-size: .95rem; color: var(--color-steel-700); }
            /* Gallery: every photo shown whole (no cropping), in columns. */
            .bp-gallery { columns: 2; column-gap: 1rem; }
            @media (min-width: 640px) { .bp-gallery { columns: 3; } }
            .bp-gallery li { break-inside: avoid; margin-bottom: 1rem; }
            .bp-preview { position: relative; }
            .bp-preview::after { content: ""; position: absolute; left: 0; right: 0; bottom: 0; height: 6rem; background: linear-gradient(to bottom, rgb(255 255 255 / 0), #fff); pointer-events: none; }
            .bp-gate { margin-top: 1.5rem; border: 1px solid var(--color-steel-200); border-top: 4px solid var(--color-gold-500); border-radius: var(--radius-panel); background: var(--color-steel-50); padding: 1.5rem; }
            .bp-gate h2 { font-size: 1.35rem; font-weight: 800; color: var(--color-steel-950); }
            .bp-gate ul { margin-top: .75rem; }
            .bp-gate li { display: flex; align-items: flex-start; gap: .5rem; color: var(--color-steel-800); }
            .bp-gate li + li { margin-top: .25rem; }
            .bp-gate-actions { margin-top: 1.25rem; display: flex; flex-wrap: wrap; align-items: center; gap: .75rem 1.25rem; }
            .bp-lang { display: inline-flex; align-items: center; gap: .4rem; min-height: 2.75rem; font-weight: 700; color: var(--color-steel-900); text-decoration: underline; text-underline-offset: .2em; }
            .bp-lang:hover { color: var(--color-gold-700, #8a5a00); }
            .bp-caption { margin-top: .5rem; max-width: 40rem; padding: 0 1rem; text-align: center; font-size: .95rem; color: rgb(255 255 255 / .85); }
        </style>
        <script type="application/ld+json">{!! json_encode(array_filter($jsonLd) + ($post->members_only ? ['isAccessibleForFree' => false] : []), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    </x-slot:head>
    @if ($post->cover)
        @php
            // A title written "Title: subtitle" shows the subtitle on a smaller second line in the banner (the colon stays for screen readers).
            $heroTitle = str_contains($title, ': ')
                ? new \Illuminate\Support\HtmlString(e(\Illuminate\Support\Str::before($title, ': ')).'<span class="sr-only">:</span><span class="mt-2 block text-lg leading-snug font-semibold text-white/90 sm:text-2xl">'.e(\Illuminate\Support\Str::after($title, ': ')).'</span>')
                : $title;
        @endphp
        <x-page-hero eyebrow="Blog" :title="$heroTitle" :image="$post->cover->url($post->cover->bestWidth(1280), $am)" :srcset="$post->cover->srcset($am)"
            :image-alt="$post->cover->alt" :focus="$heroFocus" :wide="(int) $post->cover->width >= 2 * max(1, (int) $post->cover->height)" split :card="str_starts_with((string) $post->cover->caption, 'Cover title card')" protect tall title-class="text-3xl leading-[1.08] font-extrabold sm:text-4xl" />
    @else
        <x-page-header eyebrow="Blog" :title="$title" />
    @endif
    <x-container class="py-10 sm:py-14">
        <div class="bp-layout">
        <article class="min-w-0 max-w-3xl">
            {{-- No author byline on posts (owner's choice); only the date is shown. --}}
            <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1">
                <p class="text-sm font-semibold text-steel-600"><time datetime="{{ $post->published_at?->timezone('Asia/Manila')->toDateString() }}">{{ $tagalog ? Blog::dateTl($post) : Blog::date($post) }}</time></p>
                @if (is_array($viewStats ?? null))
                    <p class="text-sm font-semibold text-steel-700" title="Only signed-in staff see this"><span aria-hidden="true">👁</span> {{ number_format($viewStats['views']) }} {{ $viewStats['views'] === 1 ? 'view' : 'views' }} · {{ number_format($viewStats['readers']) }} {{ $viewStats['readers'] === 1 ? 'reader' : 'readers' }} <span class="font-normal text-steel-500">(staff only)</span></p>
                @endif
                @if ($tagalog)
                    <a href="/lang/en?back={{ $enPath }}" class="bp-lang" hreflang="en" lang="en"><span aria-hidden="true">🌐</span> Read in English</a>
                @elseif ($tl)
                    <a href="/lang/fil?back={{ $enPath }}" class="bp-lang" hreflang="fil" lang="fil"><span aria-hidden="true">🌐</span> Basahin sa Filipino</a>
                @endif
            </div>
            @include('partials.blog-share', ['shareUrl' => url($pagePath), 'shareTitle' => $title])
            @if ($post->is_sample && ! Site::isProduction())<div class="mt-3"><x-sample-badge label="Sample post" /></div>@endif
            @if ($post->status !== 'published')
                <p role="status" class="mt-4 rounded-[var(--radius-control)] border border-gold-500 bg-gold-50 px-4 py-3 text-sm font-semibold text-steel-900">Staff preview: this post is not published yet. Only signed-in staff can see it.</p>
            @endif
            @if ($video)
                <div class="bp-video-inline">@include('partials.blog-video', ['video' => $video])</div>
            @endif
            @if ($fullAccess)
                <x-paragraphs :text="$text" :videos="true" :photos="$post->photos" :admin="$am" :standards="true" class="mt-8 text-lg leading-relaxed text-steel-800" />
            @else
                <div class="bp-preview"><x-paragraphs :text="$preview" :videos="true" :standards="true" class="mt-8 text-lg leading-relaxed text-steel-800" /></div>
                @php
                    $lockedPhotos = $lockedPhotos ?? 0;
                    $g = $tagalog ? [
                        'title' => 'Gusto mo bang mabasa ang kabuuan? Sumali nang libre!',
                        'lead' => $lockedPhotos > 0
                            ? "Naghihintay sa iyo ang buong kuwento at {$lockedPhotos} larawan. Libre ang JFL Solar account at wala pang isang minuto ang pag-sign up."
                            : 'Naghihintay sa iyo ang buong kuwento. Libre ang JFL Solar account at wala pang isang minuto ang pag-sign up.',
                        'perks' => ['Basahin nang buo ang bawat blog post, kasama ang lahat ng larawan', 'Gumawa, mag-save at mag-print ng sarili mong Solar PV quotation gamit ang Make a Quotation', 'Mag-react at mag-comment sa mga post', 'Magtanong at sumali sa mga talakayan sa aming forum'],
                        'free' => 'Libre. Walang bayad, walang credit card.',
                        'email' => 'Mag-sign up gamit ang email', 'member' => 'Miyembro ka na?', 'signin' => 'Mag-sign in',
                    ] : [
                        'title' => 'Enjoying the story? Join free to read the rest',
                        'lead' => $lockedPhotos > 0
                            ? "The full story and {$lockedPhotos} photos are waiting for you. A JFL Solar account is free, and signing up takes less than a minute."
                            : 'The full story is waiting for you. A JFL Solar account is free, and signing up takes less than a minute.',
                        'perks' => ['Read every blog post in full, with all the photos', 'Make, save and print your own Solar PV quotations with Make a Quotation', 'React to and comment on posts', 'Ask questions and join the discussions in our forum'],
                        'free' => 'Free. No payment, no credit card.',
                        'email' => 'Sign up with email', 'member' => 'Already a member?', 'signin' => 'Sign in',
                    ];
                @endphp
                <section class="bp-gate" aria-labelledby="bp-gate-title">
                    <p class="text-sm font-semibold tracking-wide text-gold-800 uppercase">{{ $tagalog ? 'Para sa mga miyembro' : 'Members only' }}</p>
                    <h2 id="bp-gate-title" class="mt-1">{{ $g['title'] }}</h2>
                    <p class="mt-2 text-steel-800">{{ $g['lead'] }}</p>
                    <ul class="bp-perks">
                        @foreach ($g['perks'] as $perk)
                            <li><x-icon name="check" class="mt-1 size-4 shrink-0 text-gold-800" />{{ $perk }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-3 text-sm font-semibold text-steel-900">{{ $g['free'] }}</p>
                    @include('partials.social-login', ['mode' => 'signup', 'next' => $pagePath])
                    <div class="bp-gate-actions">
                        <a href="/signup?next={{ $nextPath }}" class="{{ Ui::button('primary', 'lg') }}">{{ $g['email'] }}</a>
                        <span class="text-steel-700">{{ $g['member'] }} <a href="/login?next={{ $nextPath }}" class="font-semibold text-steel-900 underline">{{ $g['signin'] }}</a></span>
                    </div>
                </section>
            @endif
            @if ($more->isNotEmpty())
                {{-- All photos (the banner photo first) as a gallery; each opens in the pop-up viewer. --}}
                <ul class="bp-gallery mt-10" aria-label="{{ $tagalog ? 'Mga larawan' : 'Photos' }}">
                    @foreach ($more as $i => $img)
                        <li>
                            <figure>
                                <button type="button" data-photo="{{ $i + $offset }}" class="bp-open bp-photo relative block w-full overflow-hidden rounded-[var(--radius-panel)] bg-steel-100">
                                    <x-media-image :asset="$img" :admin="$am" sizes="(min-width: 640px) 250px, 50vw" draggable="false" style="display: block; width: 100%; height: auto" />
                                    <span class="bp-shield" aria-hidden="true"></span>
                                    <span class="sr-only">{{ $tagalog ? 'Palakihin ang larawan' : 'Enlarge photo' }}: {{ $img->alt }}</span>
                                </button>
                                @if ($img->caption)<figcaption class="mt-2 text-sm text-steel-600">{{ $img->caption }}</figcaption>@endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @endif
            <div class="mt-12 border-t border-steel-200" style="padding-top: 1.5rem">
                @include('partials.blog-share', ['shareUrl' => url($pagePath), 'shareTitle' => $title])
            </div>
            <div class="mt-6 flex flex-col gap-2 sm:flex-row">
                <a href="/blog" class="{{ Ui::button('secondary', 'lg') }}"><span aria-hidden="true">←</span> {{ $tagalog ? 'Lahat ng post' : 'All posts' }}</a>
            </div>
        </article>
        <aside id="comments" class="bp-aside{{ $video ? ' has-video' : '' }}" style="scroll-margin-top: 6rem">
            @if ($video)
                <div class="bp-video-side">@include('partials.blog-video', ['video' => $video])</div>
            @endif
            @if ($post->status === 'published')
            @include('partials.blog-comments')
            @endif
            <div class="bp-side-sticky">
            @if (($morePosts ?? collect())->isNotEmpty())
                <nav class="bp-more" aria-labelledby="bp-more-title">
                    <h2 id="bp-more-title" class="text-lg font-extrabold text-steel-950">{{ $tagalog ? 'Iba pang post sa blog' : 'More from the blog' }}</h2>
                    <ul class="mt-3 space-y-1">
                        @foreach ($morePosts as $mp)
                            @php $mpTl = $tagalog && \App\Support\Blog::tagalog($mp); @endphp
                            <li>
                                <a href="/blog/{{ $mp->slug }}{{ $mpTl ? '/tagalog' : '' }}" class="bp-more-link">
                                    <span class="bp-more-thumb">
                                        @if ($mp->cover)
                                            <x-media-image :asset="$mp->cover" sizes="72px" class="h-full w-full" style="object-position: {{ \App\Support\Blog::focus($mp->cover) }}" />
                                        @endif
                                    </span>
                                    <span class="min-w-0">
                                        <span class="bp-more-title">{{ $mpTl ? (\App\Support\Blog::tagalog($mp)['title'] ?? $mp->title) : $mp->title }}</span>
                                        <span class="mt-0.5 block text-xs text-steel-600">{{ $tagalog ? \App\Support\Blog::dateTl($mp) : \App\Support\Blog::date($mp) }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="/blog" class="mt-3 inline-block text-sm font-semibold text-steel-900 underline">{{ $tagalog ? 'Lahat ng post' : 'All posts' }} <span aria-hidden="true">→</span></a>
                </nav>
            @endif
            @if (($draftPosts ?? collect())->isNotEmpty())
                {{-- Upcoming posts: staff see every draft (and can open it); everyone else sees the scheduled ones with their date. --}}
                @php $isStaff = auth('web')->check(); @endphp
                <nav class="bp-more mt-6" aria-labelledby="bp-drafts-title">
                    <h2 id="bp-drafts-title" class="text-lg font-extrabold text-steel-950">{{ $tagalog ? 'Mga darating na post' : 'Upcoming posts' }}</h2>
                    <ul class="mt-3 space-y-1">
                        @foreach ($draftPosts as $dp)
                            @php $dpTl = $tagalog && \App\Support\Blog::tagalog($dp); @endphp
                            <li>
                                <a href="/blog/{{ $dp->slug }}{{ $dpTl ? '/tagalog' : '' }}" class="bp-more-link">
                                    <span class="bp-more-thumb">
                                        @if ($dp->cover)
                                            <x-media-image :asset="$dp->cover" sizes="72px" :admin="$isStaff" class="h-full w-full" style="object-position: {{ \App\Support\Blog::focus($dp->cover) }}" />
                                        @else
                                            <span class="bp-soon-thumb" aria-hidden="true">{{ $tagalog ? 'Malapit na' : 'Coming soon' }}</span>
                                        @endif
                                    </span>
                                    <span class="min-w-0">
                                        <span class="bp-more-title">{{ $dpTl ? (\App\Support\Blog::tagalog($dp)['title'] ?? $dp->title) : $dp->title }}</span>
                                        <span class="mt-0.5 block text-xs text-steel-600">{{ $tagalog ? 'Malapit na:' : 'Coming soon:' }} {{ $tagalog ? \App\Support\Blog::dateTl($dp) : \App\Support\Blog::date($dp) }}</span>
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif
            </div>
            <script>
                (() => {
                    const el = document.querySelector('.bp-side-sticky');
                    if (!el) return;
                    const fit = () => { el.style.top = Math.min(96, window.innerHeight - el.offsetHeight - 16) + 'px'; };
                    fit(); window.addEventListener('resize', fit); window.addEventListener('load', fit);
                })();
            </script>
        </aside>
        </div>
    </x-container>

    @if ($viewer)
        <dialog id="photo-viewer" class="bp-viewer" aria-label="Photo viewer">
            <button type="button" class="bp-btn bp-close" data-viewer="close" aria-label="Close photo viewer">✕</button>
            <div class="bp-stage bp-photo">
                <img id="photo-viewer-img" src="" alt="" draggable="false">
                <span class="bp-shield" aria-hidden="true"></span>
            </div>
            <p id="photo-viewer-caption" class="bp-caption" aria-live="polite"></p>
            @if (count($viewer) > 1)
                <div class="bp-bar">
                    <button type="button" class="bp-btn" data-viewer="prev" aria-label="Previous photo">←</button>
                    <span id="photo-viewer-count" class="text-sm"></span>
                    <button type="button" class="bp-btn" data-viewer="next" aria-label="Next photo">→</button>
                </div>
            @endif
        </dialog>
        <script>
            (function () {
                var photos = @json($viewer), at = 0;
                var dlg = document.getElementById('photo-viewer'), img = document.getElementById('photo-viewer-img');
                var cap = document.getElementById('photo-viewer-caption'), count = document.getElementById('photo-viewer-count');
                function show(i) {
                    at = (i + photos.length) % photos.length;
                    img.src = photos[at].src; img.alt = photos[at].alt;
                    cap.textContent = photos[at].caption || '';
                    if (count) count.textContent = (at + 1) + ' / ' + photos.length;
                }
                document.querySelectorAll('[data-photo]').forEach(function (b) {
                    b.addEventListener('click', function () { show(+b.dataset.photo); if (dlg.showModal) dlg.showModal(); });
                });
                dlg.addEventListener('click', function (e) {
                    var act = e.target.closest('[data-viewer]');
                    if (act) { act.dataset.viewer === 'close' ? dlg.close() : show(at + (act.dataset.viewer === 'next' ? 1 : -1)); }
                    else if (e.target === dlg) dlg.close(); // click on the dark background
                });
                dlg.addEventListener('keydown', function (e) {
                    if (e.key === 'ArrowRight') show(at + 1);
                    if (e.key === 'ArrowLeft') show(at - 1);
                });
                // Deterrent against saving: no context menu or dragging on the photos.
                document.querySelectorAll('.bp-photo').forEach(function (el) {
                    el.addEventListener('contextmenu', function (e) { e.preventDefault(); });
                    el.addEventListener('dragstart', function (e) { e.preventDefault(); });
                });
            })();
        </script>
    @endif
</x-site-layout>
