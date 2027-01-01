{{-- Website chat assistant (AI). Shown only when Chatbot::available(). Progressive enhancement: without JavaScript nothing shows. --}}
@php $chatPhone = \App\Support\PublicContent::settings()->phone_display; @endphp
<div id="jfl-chat" data-csrf="{{ csrf_token() }}" hidden>
    <style>
        #jfl-chat-btn { position: fixed; right: 1rem; bottom: 1rem; z-index: 45; display: inline-flex; align-items: center; gap: .5rem; min-height: 4rem; padding: .2rem 1.2rem .2rem .9rem; border-radius: 999px; border: 0; background: var(--color-steel-900); color: #fff; font-weight: 700; font-size: .95rem; box-shadow: 0 8px 24px rgb(0 0 0 / .22); cursor: pointer; }
        #jfl-chat-btn:hover { background: var(--color-steel-800); }
        #jfl-chat-btn:focus-visible, #jfl-chat button:focus-visible, #jfl-chat textarea:focus-visible, #jfl-chat a:focus-visible { outline: 3px solid var(--color-gold-500); outline-offset: 2px; }
        #jfl-chat-btn svg { width: 1.35rem; height: 1.35rem; }
        #jfl-chat .jc-face { width: 3.6rem; height: 3.6rem; flex: none; object-fit: cover; border-radius: 999px; background: #e8f2fb; box-shadow: 0 0 0 2px rgb(255 255 255 / .85); margin-left: -.45rem; }
        #jfl-chat .jc-face-head { margin-left: 0; width: 3rem; height: 3rem; }
        /* Buckny comes alive: waves on hover, breathes while the chat is open, bounces while he is typing. */
        @keyframes jc-wave { 0%, 100% { transform: rotate(0) } 20% { transform: rotate(-14deg) scale(1.08) } 40% { transform: rotate(12deg) scale(1.08) } 60% { transform: rotate(-8deg) scale(1.05) } 80% { transform: rotate(5deg) } }
        @keyframes jc-bob { 0%, 100% { transform: translateY(0) rotate(0) } 25% { transform: translateY(-2px) rotate(-3deg) } 75% { transform: translateY(1px) rotate(3deg) } }
        @keyframes jc-talk { 0%, 100% { transform: translateY(0) scale(1) } 50% { transform: translateY(-4px) scale(1.06) } }
        @keyframes jc-peek { 0%, 86%, 100% { transform: rotate(0) } 90% { transform: rotate(-12deg) } 94% { transform: rotate(10deg) } }
        #jfl-chat .jc-face { transform-origin: 50% 85%; }
        #jfl-chat-btn .jc-face { animation: jc-peek 6s ease-in-out 2s infinite; }
        #jfl-chat-btn:hover .jc-face, #jfl-chat-btn:focus-visible .jc-face { animation: jc-wave .7s ease-in-out; }
        #jfl-chat-panel .jc-face-head { animation: jc-bob 3s ease-in-out infinite; cursor: pointer; }
        #jfl-chat-panel .jc-face-head:hover { animation: jc-wave .7s ease-in-out; }
        #jfl-chat-panel.is-thinking .jc-face-head { animation: jc-talk .55s ease-in-out infinite; }
        /* Buckny says hello: a speech bubble above the button on hover/focus, and above his face in the chat when it opens or he is clicked. */
        .jc-say { position: fixed; right: 1rem; bottom: 4.6rem; z-index: 45; max-width: min(16rem, calc(100vw - 2rem)); padding: .6rem .8rem; border-radius: .9rem .9rem .2rem .9rem; background: #fff; color: var(--color-steel-950); font-size: .9rem; font-weight: 600; line-height: 1.35; box-shadow: 0 8px 24px rgb(15 23 42 / .22), 0 0 0 1px rgb(15 23 42 / .08); opacity: 0; transform: translateY(6px) scale(.96); transform-origin: 90% 100%; transition: opacity .18s ease, transform .18s ease; pointer-events: none; }
        #jfl-chat-btn:hover + .jc-say, #jfl-chat-btn:focus-visible + .jc-say, .jc-say.is-on { opacity: 1; transform: none; }
        #jfl-chat-btn[hidden] + .jc-say { display: none; }
        body:has([data-compare-sticky]:not(.hidden)) #jfl-chat-btn + .jc-say { bottom: 8.35rem; }
        #jfl-chat-btn:hover .jc-face, #jfl-chat-btn:focus-visible .jc-face { animation: jc-wave .7s ease-in-out, jc-talk .32s ease-in-out .7s 5; }
        .jc-head { position: relative; }
        .jc-say-head { position: absolute; left: .6rem; top: calc(100% + .4rem); right: auto; bottom: auto; z-index: 3; border-radius: .2rem .9rem .9rem .9rem; transform-origin: 10% 0; }
        #jfl-chat-panel.is-saying .jc-face-head { animation: jc-talk .32s ease-in-out 6; }
        @media (prefers-reduced-motion: reduce) { #jfl-chat .jc-face, #jfl-chat-panel .jc-face-head, #jfl-chat-panel.is-thinking .jc-face-head, #jfl-chat-panel.is-saying .jc-face-head { animation: none !important; } .jc-say { transition: none; } }
        body:has([data-compare-sticky]:not(.hidden)) #jfl-chat-btn { bottom: 4.75rem; }
        #jfl-chat-panel { position: fixed; right: 1rem; bottom: 1rem; z-index: 46; width: 24rem; max-width: calc(100vw - 2rem); height: min(40rem, calc(100vh - 6.5rem)); display: flex; flex-direction: column; overflow: hidden; border-radius: 1rem; border: 1px solid var(--color-steel-200); background: #fff; box-shadow: 0 16px 48px rgb(0 0 0 / .25); }
        #jfl-chat-panel[hidden] { display: none; }
        .jc-head { display: flex; align-items: center; justify-content: space-between; gap: .5rem; padding: .4rem .7rem; background: var(--color-steel-900); color: #fff; }
        .jc-head p { margin: 0; font-weight: 700; line-height: 1.2; }
        .jc-head small { display: block; font-weight: 400; font-size: .78rem; color: var(--color-steel-200); }
        .jc-head .jc-icon { width: 2.25rem; height: 2.25rem; }
        .jc-icon { display: inline-flex; align-items: center; justify-content: center; width: 2.75rem; height: 2.75rem; border: 0; border-radius: .5rem; background: transparent; color: inherit; cursor: pointer; }
        .jc-icon:hover { background: rgb(255 255 255 / .12); }
        .jc-log { flex: 1; overflow-y: auto; overscroll-behavior: contain; padding: .9rem; display: flex; flex-direction: column; gap: .6rem; background: var(--color-steel-50); }
        .jc-msg { max-width: 88%; padding: .6rem .8rem; border-radius: .9rem; line-height: 1.45; font-size: .95rem; white-space: pre-wrap; word-wrap: break-word; }
        .jc-bot { align-self: flex-start; background: #fff; border: 1px solid var(--color-steel-200); color: var(--color-steel-900); border-bottom-left-radius: .25rem; }
        .jc-agent { border-color: var(--color-gold-500); }
        .jc-who { display: block; margin-bottom: .15rem; font-size: .72rem; font-weight: 700; color: var(--color-steel-600); white-space: normal; }
        #jfl-chat-btn.has-new { box-shadow: 0 0 0 3px var(--color-gold-500), 0 8px 24px rgb(0 0 0 / .22); }
        .jc-me { align-self: flex-end; background: var(--color-steel-900); color: #fff; border-bottom-right-radius: .25rem; }
        .jc-bot a { color: var(--color-steel-950); font-weight: 600; text-decoration: underline; }
        .jc-note { align-self: center; font-size: .8rem; color: var(--color-steel-600); text-align: center; }
        .jc-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
        .jc-chip { min-height: 2.5rem; padding: 0 .8rem; border-radius: 999px; border: 1px solid var(--color-steel-300); background: #fff; color: var(--color-steel-900); font-size: .85rem; font-weight: 600; cursor: pointer; text-align: left; }
        .jc-chip:hover { border-color: var(--color-steel-900); }
        .jc-dots { display: inline-flex; gap: .25rem; } .jc-dots i { width: .45rem; height: .45rem; border-radius: 50%; background: var(--color-steel-400); animation: jcb 1s infinite ease-in-out; } .jc-dots i:nth-child(2) { animation-delay: .15s; } .jc-dots i:nth-child(3) { animation-delay: .3s; }
        @keyframes jcb { 0%, 80%, 100% { opacity: .3; transform: translateY(0); } 40% { opacity: 1; transform: translateY(-3px); } }
        @media (prefers-reduced-motion: reduce) { .jc-dots i { animation: none; } }
        .jc-form { display: flex; gap: .5rem; align-items: flex-end; padding: .6rem; border-top: 1px solid var(--color-steel-200); background: #fff; }
        .jc-form textarea { flex: 1; min-height: 2.75rem; max-height: 7rem; resize: none; padding: .6rem .7rem; border: 1px solid var(--color-steel-500); border-radius: .6rem; font: inherit; font-size: 1rem; color: var(--color-steel-950); }
        .jc-send { min-height: 2.75rem; padding: 0 1rem; border: 0; border-radius: .6rem; background: var(--color-gold-500); color: var(--color-steel-950); font-weight: 700; cursor: pointer; }
        .jc-send:disabled { opacity: .5; cursor: not-allowed; }
        .jc-foot { padding: 0 .75rem .55rem; background: #fff; font-size: .72rem; color: var(--color-steel-600); }
        .jc-foot a { color: inherit; text-decoration: underline; }
        @media (max-width: 479.98px) {
            #jfl-chat-btn .jc-label { display: none; } #jfl-chat-btn { padding: 0; width: 3.25rem; justify-content: center; }
            #jfl-chat-panel { right: 0; bottom: 0; width: 100vw; max-width: 100vw; height: 88vh; height: 88dvh; border-radius: 1rem 1rem 0 0; }
        }
        /* Reactions on Buckny's and staff's messages, and the emoji picker. */
        .jc-msg { position: relative; }
        .jc-msg.has-rx { margin-bottom: .55rem; }
        .jc-rx { position: absolute; left: .5rem; bottom: -.95rem; display: inline-flex; align-items: center; justify-content: center; min-width: 1.9rem; height: 1.9rem; padding: 0 .3rem; border-radius: 999px; border: 1px solid var(--color-steel-200); background: #fff; color: var(--color-steel-600); font-size: 1rem; line-height: 1; cursor: pointer; opacity: 0; transition: opacity .12s ease; box-shadow: 0 1px 3px rgb(15 23 42 / .12); white-space: nowrap; }
        .jc-rx svg { width: 1.05rem; height: 1.05rem; }
        .jc-msg:hover .jc-rx, .jc-msg:focus-within .jc-rx, .jc-rx.is-set, .jc-rx[aria-expanded="true"] { opacity: 1; }
        .jc-rx.is-set { font-size: 1.05rem; border-color: var(--color-gold-500); }
        @media (hover: none) { .jc-rx { opacity: .8; } }
        .jc-rbar { position: absolute; left: .2rem; top: calc(100% + 1.05rem); z-index: 3; display: flex; gap: .1rem; padding: .25rem; border-radius: 999px; background: #fff; box-shadow: 0 6px 20px rgb(15 23 42 / .2), 0 0 0 1px rgb(15 23 42 / .08); white-space: nowrap; }
        .jc-rbar button { width: 2.4rem; height: 2.4rem; border: 0; border-radius: 999px; background: transparent; font-size: 1.35rem; line-height: 1; cursor: pointer; transition: transform .1s ease; }
        .jc-rbar button:hover, .jc-rbar button:focus-visible { background: var(--color-steel-100); transform: scale(1.15); }
        .jc-rbar button[aria-pressed="true"] { background: var(--color-gold-100); }
        .jc-form { position: relative; }
        .jc-emo { flex: none; width: 2.75rem; height: 2.75rem; border: 0; border-radius: .6rem; background: transparent; color: var(--color-steel-600); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
        .jc-emo:hover, .jc-emo[aria-expanded="true"] { background: var(--color-steel-100); color: var(--color-steel-900); }
        .jc-emo svg { width: 1.5rem; height: 1.5rem; }
        .jc-emopanel { position: absolute; left: .5rem; right: .5rem; bottom: calc(100% + .35rem); z-index: 4; display: grid; grid-template-columns: repeat(8, 1fr); gap: .1rem; max-height: 12.5rem; overflow-y: auto; padding: .4rem; border-radius: .8rem; background: #fff; box-shadow: 0 10px 30px rgb(15 23 42 / .22), 0 0 0 1px rgb(15 23 42 / .08); }
        .jc-emopanel[hidden] { display: none; }
        .jc-emopanel button { height: 2.5rem; border: 0; border-radius: .5rem; background: transparent; font-size: 1.4rem; line-height: 1; cursor: pointer; }
        .jc-emopanel button:hover, .jc-emopanel button:focus-visible { background: var(--color-steel-100); }
        .jc-emopanel p { grid-column: 1 / -1; margin: .1rem .2rem .2rem; font-size: .72rem; color: var(--color-steel-600); }
        @media print { #jfl-chat { display: none !important; } }
    </style>
    <button type="button" id="jfl-chat-btn" aria-expanded="false" aria-controls="jfl-chat-panel">
        <img src="/images/buckny.jpg?v=6" alt="" width="40" height="40" class="jc-face">
        <span class="jc-label">Ask Buckny</span>
    </button>
    <span class="jc-say" aria-hidden="true">Hello, I’m Buckny. How may I help you today?</span>
    <section id="jfl-chat-panel" role="dialog" aria-label="Buckny, the JFL Solar chat assistant" hidden>
        <div class="jc-head">
            <img src="/images/buckny.jpg?v=6" alt="" width="40" height="40" class="jc-face jc-face-head" title="Click me to say hello">
            <p style="margin-right: auto"><span data-chat-title>Buckny</span><small data-chat-sub>Happy to serve!</small></p>
            <span class="jc-say jc-say-head" aria-hidden="true">Hello, I’m Buckny. How may I help you today?</span>
            <div>
                <button type="button" class="jc-icon" data-chat-reset title="Start a new chat"><svg aria-hidden="true" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg><span class="sr-only">Start a new chat</span></button>
                <button type="button" class="jc-icon" data-chat-close title="Close chat"><svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg><span class="sr-only">Close chat</span></button>
            </div>
        </div>
        <div class="jc-log" data-chat-log role="log" aria-live="polite"></div>
        <form class="jc-form" data-chat-form>
            <div class="jc-emopanel" id="jfl-chat-emo" data-chat-emopanel role="group" aria-label="Emojis" hidden></div>
            <button type="button" class="jc-emo" data-chat-emo aria-expanded="false" aria-controls="jfl-chat-emo" title="Emojis"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.3 2 3.5 2 3.5-2 3.5-2"/><path d="M9 9.5h.01M15 9.5h.01" stroke-width="2.6"/></svg><span class="sr-only">Add an emoji</span></button>
            <label for="jfl-chat-input" class="sr-only">Your message</label>
            <textarea id="jfl-chat-input" rows="1" maxlength="1000" placeholder="Type your question…" autocomplete="off"></textarea>
            <button type="submit" class="jc-send">Send</button>
        </form>
        <p class="jc-foot">Answers are by AI and may be wrong — Sales confirms prices and stock. Chats are saved for {{ \App\Support\ChatLog::KEEP_DAYS }} days and remembered on this device. Don’t share card numbers or passwords. <a href="/privacy#chat">Privacy</a></p>
    </section>
    <script>
        (() => {
            const root = document.getElementById('jfl-chat');
            if (!root || !window.fetch) return;
            root.hidden = false;
            const btn = root.querySelector('#jfl-chat-btn'), panel = root.querySelector('#jfl-chat-panel'), log = root.querySelector('[data-chat-log]');
            const form = root.querySelector('[data-chat-form]'), input = root.querySelector('#jfl-chat-input'), send = root.querySelector('.jc-send');
            const KEY = 'jfl-chat-v1';
            const greeting = 'Hello, I’m Buckny, the JFL Solar assistant. How may I help you today? Ask me about our solar panels, inverters, batteries, packages, prices, delivery and payment. Puwede rin tayong mag-usap sa Filipino! 😊';
            const REACTIONS = @json(\App\Support\ChatLog::REACTIONS);
            const EMOJIS = ['😊', '😀', '😂', '🤣', '😍', '🥰', '😉', '😎', '🤔', '😅', '🙂', '😢', '😭', '😮', '😡', '😴', '🙏', '👍', '👎', '👌', '👏', '🙌', '💪', '🤝', '❤️', '💯', '🔥', '🎉', '✅', '❌', '⭐', '👋', '☀️', '⚡', '🔋', '💡', '🏠', '🔌', '📦', '🚚', '💰', '📞'];
            // Typed emoticons become emoji when the message is sent: ":)" → 🙂, "<3" → ❤️ and so on.
            const EMOTICONS = { ':)': '🙂', ':-)': '🙂', ':]': '🙂', '=)': '🙂', ':D': '😄', ':-D': '😄', '=D': '😄', ';)': '😉', ';-)': '😉', ':(': '🙁', ':-(': '🙁', ":'(": '😢', ':P': '😛', ':p': '😛', ':-P': '😛', ':-p': '😛', ':O': '😮', ':o': '😮', ':-O': '😮', '<3': '❤️', '</3': '💔', 'XD': '😆', 'xD': '😆', ':*': '😘', ':-*': '😘', '(y)': '👍', '(Y)': '👍', '^_^': '😊', '^^': '😊', ':/': '😕', ':-/': '😕', ':|': '😐', 'B)': '😎', 'B-)': '😎', 'T_T': '😭', ';(': '😢' };
            const emoRe = new RegExp('(^|\\s)(' + Object.keys(EMOTICONS).sort((a, b) => b.length - a.length).map((k) => k.replace(/[.*+?^${}()|[\]\\\/]/g, '\\$&')).join('|') + ')(?=$|\\s|[.,!?])', 'g');
            const emoticons = (t) => t.replace(emoRe, (all, pre, k) => pre + EMOTICONS[k]);
            const starters = ['How much is the 6kW Trio Package?', 'Which battery should I choose?', 'How do I order and pick up?', 'Talk to a person', 'Mag-Filipino tayo'];
            // messages: what the visitor sees (user, assistant = Buckny, agent = JFL Solar staff in a live chat, note).
            let messages = [], busy = false, live = false, agent = '', srv = 0;
            // The chat is remembered on this device (localStorage), so a returning visitor sees their earlier chat
            // and can carry on. It is forgotten after {{ \App\Support\ChatLog::KEEP_DAYS }} days without a message (the
            // same as the saved copy on our side) or when the visitor taps "Start a new chat".
            let store = null; try { store = window.localStorage; store.setItem(KEY + '-t', '1'); store.removeItem(KEY + '-t'); } catch (e) { try { store = window.sessionStorage; } catch (e2) { store = null; } }
            const KEEP_MS = {{ \App\Support\ChatLog::KEEP_DAYS }} * 864e5;
            const get = (k) => { try { return store ? store.getItem(k) : null; } catch (e) { return null; } };
            const put = (k, v) => { try { if (store) store.setItem(k, v); } catch (e) {} };
            const forget = () => { try { [KEY, KEY + '-live', KEY + '-id', KEY + '-at'].forEach((k) => store && store.removeItem(k)); } catch (e) {} };
            // Chats from before this change were kept per tab (sessionStorage): carry them over once.
            try { if (store === window.localStorage && !get(KEY) && sessionStorage.getItem(KEY)) { [KEY, KEY + '-live', KEY + '-id'].forEach((k) => { const v = sessionStorage.getItem(k); if (v) put(k, v); }); put(KEY + '-at', String(Date.now())); } } catch (e) {}
            if (Number(get(KEY + '-at') || 0) && Date.now() - Number(get(KEY + '-at')) > KEEP_MS) forget();
            try { const saved = JSON.parse(get(KEY) || '[]'); if (Array.isArray(saved)) messages = saved.filter((m) => m && ['user', 'assistant', 'agent', 'note'].includes(m.role) && typeof m.content === 'string').slice(-60); } catch (e) {}
            try { const st = JSON.parse(get(KEY + '-live') || '{}'); live = !!st.live; agent = String(st.agent || ''); srv = Number(st.srv) || 0; } catch (e) {}
            const save = () => { put(KEY, JSON.stringify(messages.slice(-60))); put(KEY + '-live', JSON.stringify({ live, agent, srv })); if (messages.length) put(KEY + '-at', String(Date.now())); };
            // What Buckny gets: alternating question/answer turns (staff replies count as answers, notes are left out).
            const history = () => {
                const out = [];
                messages.forEach((m) => {
                    if (m.role === 'note') return;
                    const role = m.role === 'user' ? 'user' : 'assistant';
                    if (out.length && out[out.length - 1].role === role) out[out.length - 1].content += '\n\n' + m.content;
                    else out.push({ role, content: m.content });
                });
                let h = out.slice(-24);
                while (h.length && h[0].role !== 'user') h = h.slice(1);
                return h.map((m) => ({ role: m.role, content: m.content.slice(0, m.role === 'user' ? 1000 : 4000) }));
            };
            const newId = () => (window.crypto && crypto.randomUUID) ? crypto.randomUUID() : Date.now().toString(36) + Math.random().toString(36).slice(2, 12);
            let cid = get(KEY + '-id') || '';
            const setId = (id) => { cid = id; put(KEY + '-id', id); };
            if (!/^[A-Za-z0-9-]{8,64}$/.test(cid) || !messages.length) setId(newId());

            // Safe rendering: text nodes only; **bold** and [label](/site-path | tel: | https://jflsolar.ph…) links.
            const linkOk = (u) => /^\/(?!\/)/.test(u) || /^tel:\+?[0-9]+$/.test(u) || /^https:\/\/(www\.)?jflsolar\.ph(\/|$)/.test(u) || /^https:\/\/(wa\.me|m\.me|www\.facebook\.com|viber\.me)\//.test(u);
            const render = (el, text) => {
                const re = /\[([^\]\n]{1,120})\]\(([^)\s]{1,300})\)|\*\*([^*\n]{1,200})\*\*/g;
                let last = 0, m;
                while ((m = re.exec(text))) {
                    el.append(document.createTextNode(text.slice(last, m.index)));
                    if (m[1] !== undefined && linkOk(m[2])) {
                        const a = document.createElement('a'); a.textContent = m[1]; a.href = m[2];
                        if (/^https?:/.test(m[2]) && !/jflsolar\.ph/.test(m[2])) { a.target = '_blank'; a.rel = 'noopener'; }
                        el.append(a);
                    } else if (m[1] !== undefined) { el.append(document.createTextNode(m[1])); }
                    else { const b = document.createElement('strong'); b.textContent = m[3]; el.append(b); }
                    last = re.lastIndex;
                }
                el.append(document.createTextNode(text.slice(last)));
            };
            const SMILE_PLUS = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.5 11.2A8.5 8.5 0 1 1 12.8 3.5"/><path d="M8.5 14s1.3 2 3.5 2 3.5-2 3.5-2"/><path d="M9 9.5h.01M15 9.5h.01" stroke-width="2.6"/><path d="M19 2.5v5M16.5 5h5"/></svg>';
            let openBar = null;
            const closeBar = (focusBtn) => { if (!openBar) return; const b = openBar; openBar = null; b.bar.remove(); b.btn.setAttribute('aria-expanded', 'false'); if (focusBtn) b.btn.focus(); };
            // A reaction button on each of Buckny's and staff's messages: tap it, pick an emoji; tap the same emoji again to remove it.
            const reactable = (d, m) => {
                d.classList.add('has-rx');
                const b = document.createElement('button'); b.type = 'button'; b.className = 'jc-rx'; b.setAttribute('aria-expanded', 'false');
                const paint = () => { if (m.r) { b.textContent = m.r; b.classList.add('is-set'); b.setAttribute('aria-label', 'Your reaction ' + m.r + '. Change reaction'); } else { b.innerHTML = SMILE_PLUS; b.classList.remove('is-set'); b.setAttribute('aria-label', 'React to this message'); } b.title = b.getAttribute('aria-label'); };
                paint();
                const pick = (e) => {
                    m.r = m.r === e ? '' : e; if (!m.r) delete m.r; save(); paint(); closeBar(true);
                    fetch('/chat/react', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': root.dataset.csrf }, body: JSON.stringify({ cid, emoji: m.r || '', text: m.content.slice(0, 120) }) }).catch(() => {});
                };
                b.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    if (openBar && openBar.btn === b) { closeBar(true); return; }
                    closeBar(false);
                    const bar = document.createElement('div'); bar.className = 'jc-rbar'; bar.setAttribute('role', 'group'); bar.setAttribute('aria-label', 'Reactions');
                    REACTIONS.forEach((e) => { const o = document.createElement('button'); o.type = 'button'; o.textContent = e; o.setAttribute('aria-pressed', String(m.r === e)); o.setAttribute('aria-label', 'React ' + e); o.addEventListener('click', (x) => { x.stopPropagation(); pick(e); }); bar.append(o); });
                    d.append(bar); openBar = { bar, btn: b }; b.setAttribute('aria-expanded', 'true');
                    bar.scrollIntoView({ block: 'nearest' }); bar.querySelector('button').focus();
                });
                d.append(b);
            };
            const bubble = (role, text, name, m) => {
                const d = document.createElement('div'); d.className = 'jc-msg ' + (role === 'user' ? 'jc-me' : 'jc-bot' + (role === 'agent' ? ' jc-agent' : ''));
                if (role === 'agent') { const w = document.createElement('span'); w.className = 'jc-who'; w.textContent = (name || 'JFL Solar') + ' · JFL Solar'; d.append(w); }
                render(d, text);
                if (m && role !== 'user') reactable(d, m);
                log.append(d); log.scrollTop = log.scrollHeight; return d;
            };
            // Scroll so the visitor's question sits at the top, with the start of Buckny's reply below it.
            const showFrom = (el) => { if (el) log.scrollTop += el.getBoundingClientRect().top - log.getBoundingClientRect().top - 8; };
            const note = (text) => { const p = document.createElement('p'); p.className = 'jc-note'; p.textContent = text; log.append(p); log.scrollTop = log.scrollHeight; };
            const draw = () => {
                openBar = null; log.textContent = '';
                bubble('assistant', greeting);
                if (!messages.length) {
                    const chips = document.createElement('div'); chips.className = 'jc-chips';
                    starters.forEach((s) => { const c = document.createElement('button'); c.type = 'button'; c.className = 'jc-chip'; c.textContent = s; c.addEventListener('click', () => ask(s)); chips.append(c); });
                    log.append(chips);
                }
                let lastQ = null;
                messages.forEach((m) => { if (m.role === 'note') { note(m.content); return; } const d = bubble(m.role, m.content, m.name, m); if (m.role === 'user') lastQ = d; });
                showFrom(lastQ);
            };
            // Buckny says hello (speech bubble + talking face) when the chat opens or his face is clicked.
            const sayBubble = root.querySelector('.jc-say-head'); let sayTimer = 0;
            // His voice: the browser's own speech engine (no sound file to download). Browsers only allow it after a click,
            // so he speaks the first time the chat is opened in a visit and whenever his face is clicked.
            const HELLO = 'Hello, I’m Buckny. How may I help you today?';
            const speak = () => {
                try {
                    const synth = window.speechSynthesis; if (!synth) return;
                    synth.cancel();
                    const u = new SpeechSynthesisUtterance(HELLO.replace('’', "'"));
                    const voices = synth.getVoices().filter((v) => /^en[-_]/i.test(v.lang));
                    const pick = ['Google US English', 'Samantha', 'Microsoft Aria', 'Microsoft Jenny', 'Microsoft Guy', 'Karen', 'Daniel'];
                    u.voice = pick.map((n) => voices.find((v) => v.name.includes(n))).find(Boolean) || voices.find((v) => /en[-_]US/i.test(v.lang)) || voices[0] || null;
                    u.lang = u.voice ? u.voice.lang : 'en-US'; u.pitch = 1.35; u.rate = 1.02; u.volume = 1;
                    synth.speak(u);
                } catch (e) {}
            };
            if (window.speechSynthesis) { window.speechSynthesis.getVoices(); window.speechSynthesis.addEventListener?.('voiceschanged', () => window.speechSynthesis.getVoices()); }
            const say = (voice) => {
                if (voice) speak();
                clearTimeout(sayTimer); panel.classList.remove('is-saying'); void panel.offsetWidth;
                panel.classList.add('is-saying'); sayBubble.classList.add('is-on');
                sayTimer = setTimeout(() => { panel.classList.remove('is-saying'); sayBubble.classList.remove('is-on'); }, 2600);
            };
            root.querySelector('.jc-face-head').addEventListener('click', () => say(true));
            const open = (yes) => {
                panel.hidden = !yes; btn.hidden = yes; btn.setAttribute('aria-expanded', String(yes)); btn.classList.remove('has-new');
                if (yes) { draw(); setTimeout(() => input.focus(), 30); let first = true; try { first = !sessionStorage.getItem(KEY + '-hello'); sessionStorage.setItem(KEY + '-hello', '1'); } catch (e) {} say(first); } else { btn.focus(); try { window.speechSynthesis?.cancel(); } catch (e) {} }
            };
            // Live chat with JFL Solar staff: header and placeholder show who is answering.
            const title = root.querySelector('[data-chat-title]'), sub = root.querySelector('[data-chat-sub]');
            const setLive = (on, name) => {
                live = !!on; agent = on ? String(name || 'JFL Solar') : '';
                title.textContent = live ? agent + ' · JFL Solar' : 'Buckny';
                sub.textContent = live ? 'Live chat with our team' : 'Happy to serve!';
                input.placeholder = live ? 'Message ' + agent + '…' : 'Type your question…';
                save();
            };
            setLive(live, agent);
            const poll = async () => {
                if (!cid || (!messages.length && !live)) return;
                try {
                    const r = await fetch('/chat/poll?cid=' + encodeURIComponent(cid) + '&since=' + srv, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                    if (!r.ok) return;
                    const d = await r.json();
                    let fresh = false;
                    (d.messages || []).forEach((m) => {
                        if (messages.some((x) => x.i === m.i)) return;
                        const item = { role: m.role, content: m.content, i: m.i }; if (m.name) item.name = m.name;
                        messages.push(item); fresh = true;
                        if (!panel.hidden) { if (m.role === 'note') note(m.content); else bubble(m.role, m.content, m.name, item); }
                    });
                    srv = Math.max(srv, Number(d.count) || 0);
                    if (!!d.live !== live || (d.live && d.agent && d.agent !== agent)) setLive(d.live, d.agent); else save();
                    if (fresh && panel.hidden) btn.classList.add('has-new');
                } catch (e) {}
            };
            // Every 3.5 s while the chat is open or staff are chatting; every 21 s in the background during a chat,
            // so a staff member who takes the chat over is noticed (the button gets a gold ring).
            let tick = 0;
            setInterval(() => { tick++; if (!document.hidden && !busy && (!panel.hidden || live || (messages.length && tick % 6 === 0))) poll(); }, 3500);
            const ask = async (text) => {
                text = emoticons(text.trim());
                if (!text || busy) return;
                busy = true; send.disabled = true; panel.classList.add('is-thinking');
                root.querySelector('.jc-chips')?.remove();
                messages.push({ role: 'user', content: text }); save();
                const question = bubble('user', text);
                if (live) {
                    let retry = false;
                    try {
                        const r = await fetch('/chat/live', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': root.dataset.csrf }, body: JSON.stringify({ cid, text }) });
                        const data = await r.json().catch(() => ({}));
                        if (r.ok && data.live) { srv = Math.max(srv, Number(data.count) || 0); save(); }
                        else if (r.status === 409) { setLive(false); messages.pop(); save(); question.remove(); retry = true; } // staff handed back: ask Buckny
                        else { messages.pop(); save(); note(r.status === 419 ? 'This page has been open a while. Please reload the page and send again.' : (data.error || 'Sorry, your message wasn’t sent. Please try again.')); }
                    } catch (e) { messages.pop(); save(); note('You seem to be offline. Please check your connection and try again.'); }
                    busy = false; send.disabled = false; panel.classList.remove('is-thinking'); input.focus();
                    if (retry) ask(text);
                    return;
                }
                const typing = document.createElement('div'); typing.className = 'jc-msg jc-bot'; typing.innerHTML = '<span class="jc-dots" aria-label="Typing"><i></i><i></i><i></i></span>'; log.append(typing); log.scrollTop = log.scrollHeight;
                try {
                    const r = await fetch('/chat', { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': root.dataset.csrf }, body: JSON.stringify({ messages: history(), cid, page: location.pathname }) });
                    typing.remove();
                    if (r.status === 419) { messages.pop(); save(); note('This page has been open a while. Please reload the page and ask again.'); return; }
                    const data = await r.json().catch(() => ({}));
                    if (r.ok && data.live) { srv = Math.max(srv, Number(data.count) || 0); setLive(true, data.agent); return; }
                    if (!r.ok || !data.reply) { messages.pop(); save(); note(data.error || 'Sorry, something went wrong. Please try again, or call {{ $chatPhone }}.'); return; }
                    srv = Math.max(srv, Number(data.count) || 0);
                    const answer = { role: 'assistant', content: data.reply }; messages.push(answer); save();
                    bubble('assistant', data.reply, '', answer);
                    showFrom(question);
                } catch (e) {
                    typing.remove(); messages.pop(); save();
                    note('You seem to be offline. Please check your connection and try again.');
                } finally { busy = false; send.disabled = false; panel.classList.remove('is-thinking'); input.focus(); }
            };
            btn.addEventListener('click', () => open(true));
            root.querySelector('[data-chat-close]').addEventListener('click', () => open(false));
            root.querySelector('[data-chat-reset]').addEventListener('click', () => { forget(); messages = []; srv = 0; setId(newId()); setLive(false); draw(); input.focus(); });
            // Emoji picker: tap an emoji to put it in the message where the cursor is.
            const emoBtn = root.querySelector('[data-chat-emo]'), emoPanel = root.querySelector('[data-chat-emopanel]');
            EMOJIS.forEach((e) => { const o = document.createElement('button'); o.type = 'button'; o.textContent = e; o.setAttribute('aria-label', e); o.addEventListener('click', () => {
                const a = input.selectionStart ?? input.value.length, z = input.selectionEnd ?? a;
                input.setRangeText(e, a, z, 'end'); input.dispatchEvent(new Event('input')); input.focus();
            }); emoPanel.append(o); });
            const tip = document.createElement('p'); tip.textContent = 'Tip: typed smileys like :) ;) :D <3 turn into emoji when you send.'; emoPanel.append(tip);
            const showEmo = (yes) => { emoPanel.hidden = !yes; emoBtn.setAttribute('aria-expanded', String(yes)); if (yes) closeBar(false); };
            emoBtn.addEventListener('click', (e) => { e.stopPropagation(); showEmo(emoPanel.hidden); if (!emoPanel.hidden) emoPanel.querySelector('button').focus(); });
            emoPanel.addEventListener('click', (e) => e.stopPropagation());
            panel.addEventListener('click', () => { closeBar(false); showEmo(false); });
            panel.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                if (openBar) { e.stopPropagation(); closeBar(true); return; }
                if (!emoPanel.hidden) { e.stopPropagation(); showEmo(false); emoBtn.focus(); return; }
                open(false);
            });
            form.addEventListener('submit', (e) => { e.preventDefault(); showEmo(false); const t = input.value; input.value = ''; input.style.height = ''; ask(t); });
            input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); } });
            input.addEventListener('input', () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 112) + 'px'; });
        })();
    </script>
</div>
