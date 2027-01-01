{{--
    Share bar on blog posts (owner's request, Jan 2027): Facebook, Messenger, Viber and WhatsApp open
    their own share screens with the post link. Instagram, TikTok and YouTube do not accept shared web
    links, so "Copy link" (paste it into a story, a bio or a comment) and, on phones, the device's own
    share sheet (which lists Instagram, TikTok and YouTube when they are installed) cover those.
    Their buttons: phone share sheet on phones; on computers, copy the link and open the site. Bar sits on the right (JF).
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
    @foreach ([
        ['instagram', 'Instagram', 'https://www.instagram.com/', '<path fill="#E4405F" d="M12 2.2c3.2 0 3.6 0 4.8.1 3.2.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 3.9 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 0C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.2 4.4 2.6 6.8 7 7C8.3 24 8.7 24 12 24s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.2-4.4-2.6-6.8-7-7C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.4 1.4 0 1 0 0 2.9 1.4 1.4 0 0 0 0-2.9z"/>'],
        ['tiktok', 'TikTok', 'https://www.tiktok.com/', '<path fill="#000" d="M12.5 0h4c.2 1.7.8 3.2 2 4.3 1.2 1.1 2.7 1.7 4.4 1.8v4c-1.6 0-3.1-.4-4.5-1.1-.6-.3-1.2-.7-1.7-1.1v8.1c0 1.6-.5 3.1-1.4 4.4A7.6 7.6 0 0 1 9 23.9 7.5 7.5 0 0 1 2.4 20a7.6 7.6 0 0 1 8.8-11.1v4.2a3.6 3.6 0 0 0-4.5 2.2 3.5 3.5 0 0 0 3.3 4.7 3.5 3.5 0 0 0 3.4-3.5V0z"/>'],
        ['youtube', 'YouTube', 'https://www.youtube.com/', '<path fill="#FF0000" d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8z"/><path fill="#fff" d="M9.6 15.6 15.8 12 9.6 8.4z"/>'],
    ] as [$key, $name, $home, $icon])
        <button type="button" class="bp-share-btn" data-share-app="{{ $home }}" data-name="{{ $name }}" data-title="{{ $shareTitle }}" data-url="{{ $shareUrl }}">
            <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icon !!}</svg>
            <span data-share-app-text>{{ $name }}</span>
        </button>
    @endforeach
</div>
<p class="bp-share-hint text-xs text-steel-600">{{ $tagalog ? 'Instagram, TikTok at YouTube: kinokopya namin ang link para i-paste mo sa iyong story, post o comment.' : 'Instagram, TikTok and YouTube: we copy the link for you to paste into your story, post or comment.' }}</p>
@once
    <style>
        .bp-share { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .5rem; margin-top: 1rem; }
        .bp-share-label { font-weight: 700; color: var(--color-steel-900); margin-right: .25rem; }
        .bp-share-btn { display: inline-flex; align-items: center; gap: .4rem; min-height: 2.75rem; padding: 0 .85rem; border: 1px solid var(--color-steel-300); border-radius: 999px; background: #fff; font-weight: 600; color: var(--color-steel-900); text-decoration: none; cursor: pointer; font-size: .9rem; }
        .bp-share-btn:hover { border-color: var(--color-steel-900); }
        .bp-share-btn svg { width: 1.15rem; height: 1.15rem; flex: none; }
        .bp-share-hint { margin-top: .35rem; text-align: right; }
        @media (max-width: 480px) { .bp-share-label { width: 100%; text-align: right; margin-right: 0; } }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-share-copy]').forEach((b) => b.addEventListener('click', async () => {
                const txt = b.querySelector('[data-share-copy-text]'), old = txt.textContent;
                try { await navigator.clipboard.writeText(b.dataset.shareCopy); txt.textContent = document.documentElement.lang === 'fil' ? 'Nakopya na!' : 'Link copied!'; }
                catch (e) { window.prompt(old, b.dataset.shareCopy); }
                setTimeout(() => { txt.textContent = old; }, 2500);
            }));
            // Instagram, TikTok and YouTube take no shared web links: on a phone, open the phone's share menu
            // (it lists those apps); on a computer, copy the link and open the site so it can be pasted there.
            const phone = window.matchMedia('(pointer: coarse)').matches && !!navigator.share;
            document.querySelectorAll('[data-share-app]').forEach((b) => b.addEventListener('click', () => {
                if (phone) { navigator.share({ title: b.dataset.title, url: b.dataset.url }).catch(() => {}); return; }
                const txt = b.querySelector('[data-share-app-text]'), old = txt.textContent;
                const done = () => { txt.textContent = document.documentElement.lang === 'fil' ? 'Nakopya na!' : 'Link copied!'; setTimeout(() => { txt.textContent = old; }, 2500); };
                if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.url).then(done, () => window.prompt(old, b.dataset.url));
                else window.prompt(old, b.dataset.url);
                window.open(b.dataset.shareApp, '_blank', 'noopener');
            }));
        });
    </script>
@endonce
