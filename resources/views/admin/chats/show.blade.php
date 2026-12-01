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
        <div class="space-y-4">
        <div id="reply" class="rounded-[var(--radius-panel)] border p-4 {{ $live ? 'border-ok-700 bg-ok-50' : 'border-steel-200 bg-white' }}" data-live-box>
            @if ($live)
                <p class="font-bold text-steel-950">Live chat: you are answering as {{ $chat->agent }} from JFL Solar. Buckny is paused.</p>
                <p class="mt-1 text-sm text-steel-700">The visitor sees your replies within a few seconds while their chat is open. If no one replies for {{ \App\Support\ChatLog::LIVE_MINUTES }} minutes, Buckny takes over again.</p>
            @else
                <p class="font-bold text-steel-950">Buckny is answering this chat.</p>
                <p class="mt-1 text-sm text-steel-700">Take it over to chat with the visitor yourself in real time. They see “{{ \App\Support\ChatLog::agentName((string) auth()->user()->name) }} from JFL Solar joined the chat.”</p>
            @endif
            <div class="mt-3 flex flex-wrap gap-2">
                @if ($live)
                    <form method="post" action="/admin/chats/{{ $chat->id }}/release">@csrf<button type="submit" class="{{ \App\Support\Ui::button('secondary', 'sm') }}">Hand back to Buckny</button></form>
                @else
                    <form method="post" action="/admin/chats/{{ $chat->id }}/takeover">@csrf<button type="submit" class="{{ \App\Support\Ui::button('primary', 'sm') }}">Take over this chat</button></form>
                @endif
            </div>
        </div>

        <section aria-label="Conversation" class="space-y-3 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4 sm:p-6" data-chat-log aria-live="polite">
            @foreach ($messages as $m)
                @include('admin.chats.message', ['m' => $m, 'md' => $md])
            @endforeach
        </section>

        <form method="post" action="/admin/chats/{{ $chat->id }}/reply" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4" data-reply-form>
            @csrf
            <label for="chat-reply" class="block font-semibold text-steel-950">Reply to the visitor</label>
            <p class="text-sm text-steel-700">@unless ($live) Sending a reply takes the chat over. @endunless Enter sends, Shift+Enter makes a new line.</p>
            <textarea id="chat-reply" name="text" rows="3" maxlength="2000" required class="mt-2 w-full rounded-md border border-steel-500 p-3">{{ old('text') }}</textarea>
            @error('text')<p class="mt-1 text-sm text-danger-700">{{ $message }}</p>@enderror
            <div class="mt-2 flex items-center gap-3">
                <button type="submit" class="{{ \App\Support\Ui::button('primary', 'sm') }}">Send reply</button>
                <span class="text-sm text-steel-600" data-reply-status role="status"></span>
            </div>
        </form>
        </div>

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
                        if (d.messages.length) window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
                        count = d.count;
                        if (d.live !== live) location.reload();
                    })
                    .catch(function () {})
                    .finally(function () { busy = false; });
            }
            setInterval(function () { if (!document.hidden) poll(); }, 3000);
            if (!form) return;
            var box = form.querySelector('textarea'), status = form.querySelector('[data-reply-status]');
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
