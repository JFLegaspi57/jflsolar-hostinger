@php
    use Illuminate\Support\Carbon;
    $at = fn ($t) => Carbon::parse($t)->timezone('Asia/Manila')->format('j F Y, g:i A');
    // Buckny writes light Markdown: show links and bold, everything else as plain text.
    $md = function (string $text): string {
        $html = e($text);
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);

        return preg_replace_callback('/\[([^\]]+)\]\(((?:\/|https?:\/\/)[^)\s]*)\)/', fn ($m) => '<a href="'.$m[2].'" target="_blank" rel="noopener" class="underline">'.$m[1].'</a>', $html);
    };
@endphp
<x-admin.layout title="Buckny chat">
    <x-admin.page-title title="Buckny chat" back="/admin/chats" back-label="All chats"
        :intro="'Started '.$at($chat->created_at).' · last message '.$at($chat->last_at)" />

    <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
        {{-- The chat window: header with who is answering, the conversation (newest at the bottom), and the reply box. --}}
        <section id="reply" aria-label="Chat window" class="flex min-w-0 flex-col overflow-hidden rounded-[var(--radius-panel)] border-2 bg-white" style="height: min(44rem, calc(100vh - 9rem)); min-height: 26rem; border-color: {{ $live ? 'var(--color-ok-700)' : 'var(--color-steel-200)' }}" data-chat-window>
            <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2 text-white" style="background: {{ $live ? 'var(--color-ok-700)' : 'var(--color-steel-900)' }}">
                <div class="min-w-0">
                    @if ($live)
                        <p class="font-bold"><span aria-hidden="true" style="display:inline-block;width:.6rem;height:.6rem;border-radius:999px;background:#86efac;margin-right:.4rem"></span>Live chat · you are {{ $chat->agent }} from JFL Solar</p>
                        <p class="text-xs" style="opacity:.9">Buckny is paused. If no one replies for {{ \App\Support\ChatLog::LIVE_MINUTES }} minutes, Buckny takes over again.</p>
                    @else
                        <p class="font-bold">Buckny is answering this chat</p>
                        <p class="text-xs" style="opacity:.9">Take it over to chat with the visitor yourself. They see “{{ \App\Support\ChatLog::agentName((string) auth()->user()->name) }} from JFL Solar joined the chat.”</p>
                    @endif
                </div>
                @if ($live)
                    <form method="post" action="/admin/chats/{{ $chat->id }}/release">@csrf<button type="submit" class="{{ \App\Support\Ui::button('secondary', 'sm') }}">Hand back to Buckny</button></form>
                @else
                    <form method="post" action="/admin/chats/{{ $chat->id }}/takeover">@csrf<button type="submit" class="{{ \App\Support\Ui::button('primary', 'sm') }}">Take over this chat</button></form>
                @endif
            </div>
            <div class="flex-1 space-y-3 overflow-y-auto bg-steel-50 p-4" style="overscroll-behavior: contain" data-chat-log role="log" aria-live="polite" tabindex="0" aria-label="Conversation">
                @foreach ($messages as $m)
                    @include('admin.chats.message', ['m' => $m, 'md' => $md])
                @endforeach
            </div>
            <form method="post" action="/admin/chats/{{ $chat->id }}/reply" class="border-t border-steel-200 bg-white p-3" data-reply-form>
                @csrf
                <label for="chat-reply" class="sr-only">Reply to the visitor</label>
                <div class="flex items-end gap-2">
                    <textarea id="chat-reply" name="text" rows="2" maxlength="2000" required placeholder="{{ $live ? 'Message the visitor…' : 'Type a reply (this takes the chat over)…' }}" class="min-w-0 flex-1 resize-none rounded-md border border-steel-500 p-2.5" style="max-height: 8rem">{{ old('text') }}</textarea>
                    <button type="submit" class="{{ \App\Support\Ui::button('primary', 'sm') }}">Send</button>
                </div>
                @error('text')<p class="mt-1 text-sm text-danger-700">{{ $message }}</p>@enderror
                <p class="mt-1 text-xs text-steel-600"><span data-reply-status role="status"></span> Enter sends · Shift+Enter for a new line · New messages appear automatically.</p>
            </form>
        </section>

        <aside class="space-y-4">
            <div class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
                <h2 class="font-bold text-steel-950">Details</h2>
                <dl class="mt-2 grid gap-x-4 gap-y-1 text-sm" style="grid-template-columns: max-content 1fr">
                    <dt class="font-semibold">Questions</dt><dd>{{ $chat->questions }}</dd>
                    <dt class="font-semibold">Language</dt><dd>{{ $chat->lang === 'fil' ? 'Filipino' : 'English' }}</dd>
                    <dt class="font-semibold">Device</dt><dd>{{ $chat->device ?: '—' }}</dd>
                    <dt class="font-semibold">Started on</dt><dd class="break-words">@if ($chat->page)<a href="{{ $chat->page }}" target="_blank" rel="noopener" class="underline">{{ $chat->page }}</a>@else — @endif</dd>
                    <dt class="font-semibold">Callback</dt><dd>@if ($chat->callback)<a href="/admin/inquiries" class="font-semibold text-ok-700 underline">Yes — see Inquiries</a>@else No @endif</dd>
                </dl>
                @if ($others)
                    <a href="/admin/chats?visitor={{ $chat->visitor }}" class="mt-3 inline-flex min-h-11 items-center text-sm font-semibold underline">{{ $others }} other {{ $others === 1 ? 'chat' : 'chats' }} from this visitor</a>
                @endif
            </div>
            <x-admin.confirm :action="'/admin/chats/'.$chat->id.'/delete'" title="Delete this chat permanently?" confirm-label="Delete permanently" label="Delete chat">
                <p>The whole conversation is removed for good. This can’t be undone.</p>
            </x-admin.confirm>
        </aside>
    </div>
    {{-- Live chat: new messages appear every 3 seconds; replies are sent without reloading. Works without JavaScript too (forms post normally). --}}
    <script>
        (function () {
            var log = document.querySelector('[data-chat-log]'), form = document.querySelector('[data-reply-form]');
            if (!log || !window.fetch) return;
            var count = {{ count($messages) }}, live = {{ $live ? 'true' : 'false' }}, busy = false;
            log.scrollTop = log.scrollHeight;
            var label = { user: 'Visitor', assistant: 'Buckny' };
            function add(m) {
                if (m.role === 'note') { var p = document.createElement('p'); p.className = 'text-center text-sm text-steel-600'; p.textContent = m.content; log.appendChild(p); return; }
                var mine = m.role === 'user', d = document.createElement('div'), h = document.createElement('p'), t = document.createElement('p');
                d.className = mine ? 'ml-auto rounded-[var(--radius-panel)] bg-steel-900 px-4 py-3 text-white' : (m.role === 'agent' ? 'mr-auto rounded-[var(--radius-panel)] border border-gold-500 bg-gold-50 px-4 py-3 text-steel-900' : 'mr-auto rounded-[var(--radius-panel)] border border-steel-200 bg-steel-50 px-4 py-3 text-steel-900');
                d.style.maxWidth = '85%'; d.style.width = 'fit-content';
                h.className = 'text-xs font-semibold ' + (mine ? 'text-steel-200' : 'text-steel-600');
                h.textContent = m.role === 'agent' ? (m.name || 'Staff') + ' · JFL Solar' : (label[m.role] || '');
                t.className = 'whitespace-pre-line break-words'; t.textContent = m.content;
                d.appendChild(h); d.appendChild(t); log.appendChild(d);
            }
            function poll() {
                if (busy) return;
                busy = true;
                fetch('/admin/chats/{{ $chat->id }}/poll?since=' + count + '&visible=' + (document.hidden ? 0 : 1), { headers: { Accept: 'application/json' }, credentials: 'same-origin', cache: 'no-store' })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (d) {
                        if (!d) return;
                        d.messages.forEach(function (m) { if (m.i >= count) add(m); });
                        if (d.messages.length) log.scrollTop = log.scrollHeight;
                        count = d.count;
                        if (d.live !== live) location.reload();
                    })
                    .catch(function () {})
                    .finally(function () { busy = false; });
            }
            setInterval(function () { if (!document.hidden) poll(); }, 3000);
            if (!form) return;
            var box = form.querySelector('textarea'), status = form.querySelector('[data-reply-status]');
            if (live || location.hash === '#reply') box.focus({ preventScroll: true });
            box.addEventListener('input', function () { box.style.height = 'auto'; box.style.height = Math.min(box.scrollHeight, 128) + 'px'; });
            box.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); } });
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var text = box.value.trim();
                if (!text) return;
                status.textContent = 'Sending…';
                fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin', body: new FormData(form) })
                    .then(function (r) { if (!r.ok) throw new Error(); box.value = ''; status.textContent = 'Sent'; if (!live) { location.reload(); return; } poll(); setTimeout(function () { status.textContent = ''; }, 2000); })
                    .catch(function () { status.textContent = 'Not sent. Please try again.'; });
            });
        })();
    </script>
</x-admin.layout>
