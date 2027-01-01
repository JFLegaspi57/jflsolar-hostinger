{{--
    Share bar on blog posts (owner's request, Jan 2027): Facebook, Messenger, Viber and WhatsApp open
    their own share screens with the post link. Instagram, TikTok and YouTube do not accept shared web
    links, so "Copy link" (paste it into a story, a bio or a comment) and, on phones, the device's own
    share sheet (which lists Instagram, TikTok and YouTube when they are installed) cover those.
    Expects $shareUrl, $shareTitle and $tagalog.
--}}
@php
    $u = rawurlencode($shareUrl);
    $t = rawurlencode($shareTitle.' '.$shareUrl);
    $label = $tagalog ? 'Ibahagi ang post na ito' : 'Share this post';
@endphp
<div class="bp-share" role="group" aria-label="{{ $label }}">
    <span class="bp-share-label">{{ $label }}:</span>
    <a class="bp-share-btn" href="https://www.facebook.com/sharer/sharer.php?u={{ $u }}" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#1877F2" d="M24 12a12 12 0 1 0-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0 0 24 12z"/></svg>
        Facebook
    </a>
    <a class="bp-share-btn" href="https://wa.me/?text={{ $t }}" target="_blank" rel="noopener">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#25D366" d="M12 0a12 12 0 0 0-10.4 18L0 24l6.2-1.6A12 12 0 1 0 12 0zm6.9 17c-.3.8-1.7 1.6-2.4 1.7-.6.1-1.4.1-2.3-.1a21 21 0 0 1-2-.8 16 16 0 0 1-6.1-5.4c-.5-.6-1.2-1.8-1.2-3.4 0-1.6.8-2.4 1.1-2.7.3-.3.6-.4.8-.4h.6c.2 0 .4 0 .7.5l1 2.4c.1.2.1.4 0 .6l-.4.6-.5.6c-.2.2-.3.4-.1.7.2.4.9 1.5 1.9 2.4 1.3 1.2 2.4 1.5 2.8 1.7.3.1.5.1.7-.1l1-1.2c.2-.3.5-.3.8-.2l2.3 1.1c.3.2.6.2.6.4.1.1.1.8-.2 1.6z"/></svg>
        WhatsApp
    </a>
    <a class="bp-share-btn" href="viber://forward?text={{ $t }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="#7360F2"/><path fill="#fff" d="M16.6 14.3c-.4-.3-.9-.6-1.3-.9-.5-.3-.9 0-1.1.3l-.4.5c-.2.2-.5.2-.5.2-2-.5-2.6-2.5-2.6-2.5s0-.3.2-.5l.5-.4c.3-.2.5-.7.2-1.1-.2-.3-.6-.9-.9-1.3-.2-.3-.8-.4-1.1-.1-1.5 1.2-.4 3.2 1.5 5.1 1.9 1.9 4 3 5.2 1.5.3-.3.2-.8-.1-.9z"/></svg>
        Viber
    </a>
    <button type="button" class="bp-share-btn" data-share-copy="{{ $shareUrl }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M10 14a5 5 0 0 0 7 0l3-3a5 5 0 0 0-7-7l-1 1M14 10a5 5 0 0 0-7 0l-3 3a5 5 0 0 0 7 7l1-1"/></svg>
        <span data-share-copy-text>{{ $tagalog ? 'Kopyahin ang link' : 'Copy link' }}</span>
    </button>
    <button type="button" class="bp-share-btn bp-share-native" hidden data-share-native data-title="{{ $shareTitle }}" data-url="{{ $shareUrl }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M12 3v12M7 8l5-5 5 5M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5"/></svg>
        {{ $tagalog ? 'Iba pa (Instagram, TikTok, YouTube)' : 'More (Instagram, TikTok, YouTube)' }}
    </button>
</div>
<p class="bp-share-hint text-xs text-steel-600">{{ $tagalog ? 'Para sa Instagram, TikTok at YouTube: kopyahin ang link at i-paste sa iyong story, bio o comment.' : 'For Instagram, TikTok and YouTube: copy the link and paste it into your story, bio or comment.' }}</p>
@once
    <style>
        .bp-share { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-top: 1rem; }
        .bp-share-label { font-weight: 700; color: var(--color-steel-900); margin-right: .25rem; }
        .bp-share-btn { display: inline-flex; align-items: center; gap: .4rem; min-height: 2.75rem; padding: 0 .85rem; border: 1px solid var(--color-steel-300); border-radius: 999px; background: #fff; font-weight: 600; color: var(--color-steel-900); text-decoration: none; cursor: pointer; font-size: .9rem; }
        .bp-share-btn:hover { border-color: var(--color-steel-900); }
        .bp-share-btn svg { width: 1.15rem; height: 1.15rem; flex: none; }
        .bp-share-hint { margin-top: .35rem; }
        @media (max-width: 480px) { .bp-share-label { width: 100%; } }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-share-copy]').forEach((b) => b.addEventListener('click', async () => {
                const txt = b.querySelector('[data-share-copy-text]'), old = txt.textContent;
                try { await navigator.clipboard.writeText(b.dataset.shareCopy); txt.textContent = document.documentElement.lang === 'fil' ? 'Nakopya na!' : 'Link copied!'; }
                catch (e) { window.prompt(old, b.dataset.shareCopy); }
                setTimeout(() => { txt.textContent = old; }, 2500);
            }));
            if (navigator.share) document.querySelectorAll('[data-share-native]').forEach((b) => {
                b.hidden = false;
                b.addEventListener('click', () => navigator.share({ title: b.dataset.title, url: b.dataset.url }).catch(() => {}));
            });
        });
    </script>
@endonce
