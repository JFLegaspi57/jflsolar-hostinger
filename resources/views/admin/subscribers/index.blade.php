@php $tab = 'inline-flex min-h-11 items-center gap-1.5 rounded-full border border-steel-300 px-4 text-sm font-semibold text-steel-800 aria-[current=page]:border-steel-900 aria-[current=page]:bg-steel-900 aria-[current=page]:text-white'; @endphp
<x-admin.layout title="Subscribers">
    @if (session('status'))<p role="status" class="mb-4 rounded-[var(--radius-control)] border border-[#b7e2c6] bg-ok-50 px-3 py-2 text-sm font-semibold text-ok-700">{{ session('status') }}</p>@endif
    <x-admin.page-title title="Subscribers" intro="People who asked for JFL Solar promos and news (ticked at account sign-up or on their account page). Download the list and send your emails from your usual email or newsletter tool. Include each person’s unsubscribe link (it is in the download)." />
    <dl class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4" aria-label="Subscriber totals">
        @foreach ([['Total subscribers', $counts['active']], ['Unsubscribed', $counts['left']], ['All sign-ups', $counts['active'] + $counts['left']], ['Joined in the last 30 days', $counts['new30']]] as $i => [$label, $value])
            <div class="rounded-[var(--radius-panel)] border {{ $i === 0 ? 'border-gold-500 bg-gold-50' : 'border-steel-200 bg-white' }} p-4">
                <dt class="text-sm font-semibold text-steel-700">{{ $label }}</dt>
                <dd class="mt-1 text-3xl font-extrabold text-steel-950 tabular">{{ number_format($value) }}</dd>
            </div>
        @endforeach
    </dl>
    @if (session('status_error'))<p role="alert" class="mb-4 rounded-[var(--radius-control)] border border-[#f1b8b8] bg-[#fdecec] px-3 py-2 text-sm font-semibold text-[#991b1b]">{{ session('status_error') }}</p>@endif
    @php $campaigns = \App\Support\Campaigns::all(); @endphp
    @if ($campaigns)
    <section id="newsletters" aria-labelledby="nl-h" class="mb-5 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-4">
        <h2 id="nl-h" class="font-bold text-steel-950">Newsletters</h2>
        <p class="mt-1 text-sm text-steel-700">One email per subscriber, with their own unsubscribe link, sent from <strong>{{ \App\Support\Campaigns::fromAddress() ?? 'the website mailbox' }}</strong> (up to {{ \App\Support\NewsletterAuto::dailyLimit() }} a day). "Send to everyone" keeps going in batches until all have it, or until the mail server stops it (for example a daily sending limit); press it again later to continue.</p>
        @if (auth('web')->user()?->isOwner())
            <form method="post" action="/admin/subscribers/newsletter-sender" class="mt-2">@csrf<input type="hidden" name="mailbox" value="{{ \App\Support\Campaigns::viaMailbox() ? '0' : '1' }}"><button type="submit" class="min-h-10 rounded-full border border-steel-400 px-4 text-sm font-semibold">{{ \App\Support\Campaigns::viaMailbox() ? 'Send newsletters from Gmail instead' : 'Send newsletters from '.(config('mail.from.address') ?: 'the website mailbox').' (Hostinger)' }}</button></form>
        @endif
        <ul class="mt-3 grid gap-3">
            @foreach ($campaigns as $slug => $c)
                @php $sentN = \App\Support\Campaigns::sentCount($slug); $leftN = \App\Support\Campaigns::waitingCount($slug); @endphp
                <li class="rounded-[var(--radius-control)] border border-steel-200 p-3" data-campaign="{{ $slug }}">
                    <p class="font-semibold text-steel-950">{{ $c['title'] }}</p>
                    <p class="text-sm text-steel-700">Subject: {{ $c['subject'] }}</p>
                    <p class="mt-1 text-sm"><strong data-sent>{{ number_format($sentN) }}</strong> sent · <strong data-left>{{ number_format($leftN) }}</strong> waiting</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <form method="post" action="/admin/subscribers/newsletter/{{ $slug }}">@csrf<input type="hidden" name="test" value="1"><button class="min-h-10 rounded-full border border-steel-400 px-4 text-sm font-semibold">Send a test copy to me</button></form>
                        @if ($leftN)<button type="button" data-send-all class="min-h-10 rounded-full bg-steel-900 px-4 text-sm font-semibold text-white">Send to everyone</button>@endif
                        @php $autoOn = \App\Support\NewsletterAuto::on($slug); @endphp
                        @if ($leftN || $autoOn)
                            <form method="post" action="/admin/subscribers/newsletter/{{ $slug }}/auto">@csrf<input type="hidden" name="on" value="{{ $autoOn ? '0' : '1' }}"><button class="min-h-10 rounded-full border border-steel-400 px-4 text-sm font-semibold">{{ $autoOn ? 'Stop automatic sending' : 'Send automatically' }}</button></form>
                        @endif
                    </div>
                    @if ($autoOn)
                        @php $auto = \App\Support\NewsletterAuto::status(); @endphp
                        <p class="mt-2 text-sm text-steel-800"><strong>Automatic: ON.</strong> {{ $leftN ? 'It goes out by itself, '.\App\Support\NewsletterAuto::BATCH.' emails every '.\App\Support\NewsletterAuto::EVERY_MINUTES.' minutes while people visit the website, up to '.\App\Support\NewsletterAuto::dailyLimit().' a day ('.\App\Support\NewsletterAuto::sentLastDay().' newsletter emails in the last 24 hours), until everyone has it.' : 'Everyone has it.' }}@if ($auto['at']) Last batch: {{ \Illuminate\Support\Carbon::parse($auto['at'])->timezone('Asia/Manila')->format('j M, g:i A') }}.@endif</p>
                        @if ($auto['error'])<p class="mt-1 text-sm text-steel-800">{{ $auto['paused'] ? 'Paused for an hour after' : 'Last' }} a sending problem: <span class="break-words">{{ $auto['error'] }}</span></p>@endif
                    @endif
                    <p data-progress class="mt-2 text-sm font-semibold text-steel-800" role="status"></p>
                </li>
            @endforeach
        </ul>
        <script>
        // Live counts: the sent / waiting numbers update by themselves every 10 seconds (no refresh needed),
        // whether the newsletter goes out from this page, from another device or automatically.
        (function () {
            var busy = false;
            async function poll() {
                if (busy || document.hidden) return;
                busy = true;
                try {
                    var r = await fetch('/admin/subscribers/newsletter-status', {headers: {'Accept': 'application/json'}, cache: 'no-store'}).then(function (x) { return x.ok ? x.json() : null; });
                    if (r) document.querySelectorAll('[data-campaign]').forEach(function (li) {
                        var c = r[li.dataset.campaign]; if (!c) return;
                        li.querySelector('[data-sent]').textContent = c.sent.toLocaleString();
                        li.querySelector('[data-left]').textContent = c.left.toLocaleString();
                        var b = li.querySelector('[data-send-all]'); if (b && !c.left && !b.disabled) b.hidden = true;
                    });
                } catch (e) {}
                busy = false;
            }
            setInterval(poll, 10000);
            document.addEventListener('visibilitychange', poll);
        })();
        document.querySelectorAll('[data-send-all]').forEach(function (btn) {
            btn.addEventListener('click', async function () {
                var li = btn.closest('[data-campaign]'), slug = li.dataset.campaign, out = li.querySelector('[data-progress]');
                btn.disabled = true;
                var token = document.querySelector('input[name=_token]').value;
                while (true) {
                    out.textContent = 'Sending…';
                    var r;
                    try { r = await fetch('/admin/subscribers/newsletter/' + slug, {method: 'POST', headers: {'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-TOKEN': token}, body: '_token=' + encodeURIComponent(token)}).then(function (x) { return x.json(); }); }
                    catch (e) { out.textContent = 'Stopped: the connection dropped. Press again to continue.'; break; }
                    li.querySelector('[data-sent]').textContent = r.total.toLocaleString();
                    li.querySelector('[data-left]').textContent = r.left.toLocaleString();
                    if (r.error) { out.textContent = 'Stopped: ' + r.error; break; }
                    if (!r.left) { out.textContent = 'Done: everyone has it.'; break; }
                    if (!r.sent) { out.textContent = 'Nothing more could be sent right now.'; break; }
                }
                btn.disabled = false;
            });
        });
        </script>
    </section>
    @endif
    <section aria-labelledby="welcome-h" class="mb-5 border-l-4 border-gold-500 bg-gold-50 p-4 text-steel-800" style="border-radius: .75rem">
        <h2 id="welcome-h" class="font-bold text-steel-950">Automatic welcome email: {{ $welcome['on'] ? 'ON' : 'OFF' }}</h2>
        <form method="post" action="/admin/subscribers/welcome/switch" class="mt-2">@csrf<input type="hidden" name="on" value="{{ $welcome['on'] ? '0' : '1' }}"><button type="submit" class="{{ \App\Support\Ui::button($welcome['on'] ? 'secondary' : 'primary') }}">{{ $welcome['on'] ? 'Turn it off' : 'Turn it on' }}</button></form>
        @if (! $welcome['on'])
            <p class="mt-2">It is switched off: new members and subscribers do not get a welcome email.</p>
        @elseif ($welcome['ready'])
            <p class="mt-1">Every new member gets “Thank you from the whole JFL Solar team + a quick tour of our website” automatically, right after signing up, from <strong>{{ $welcome['from'] ?? 'the website’s mailbox' }}</strong>{{ $welcome['gmail'] ? ' (Gmail)' : '' }}. Received so far (automatically, or by hand from Gmail): <strong class="tabular">{{ $welcome['sent'] }}</strong>.</p>
            @if ($welcome['error'])
                <p class="mt-2 text-sm text-steel-800"><strong>Last sending problem</strong>@if ($welcome['errorAt'] ?? null) ({{ $welcome['errorAt'] }})@endif: <span class="break-words">{{ $welcome['error'] }}</span></p>
            @endif
            @if ($welcome['pending'])
                <form method="post" action="/admin/subscribers/welcome" class="mt-3">@csrf<button type="submit" class="{{ \App\Support\Ui::button('primary') }}">Send it to {{ $welcome['pending'] }} waiting {{ $welcome['pending'] === 1 ? 'member' : 'members' }}</button></form>
            @endif
        @else
            <p class="mt-1">The welcome email is ready, but the website’s mail server is not set up, so it can’t be sent yet.</p>
        @endif
        @if ($welcome['check'] ?? null)
            <form method="post" action="/admin/subscribers/mail-password" class="mt-3 flex flex-wrap items-end gap-2" autocomplete="off">
                @csrf
                <label class="grid gap-1 text-sm font-semibold text-steel-900">Mailbox password for {{ $welcome['check']['Username'] ?: 'the website mailbox' }}
                    <input type="password" name="password" autocomplete="new-password" required maxlength="200" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 px-3 font-normal" style="width: 16rem">
                </label>
                <button type="submit" class="{{ \App\Support\Ui::button('primary') }}">Save and test</button>
            </form>
            <p class="mt-1 text-xs text-steel-700">The same password you use for this mailbox in Hostinger → Emails. It is saved encrypted and never shown again. The test signs in to the mail server without sending any email.</p>
            <details class="mt-3 text-sm">
                <summary class="cursor-pointer font-semibold">Check the mail settings</summary>
                <dl class="mt-2 grid gap-1" style="grid-template-columns: max-content 1fr; column-gap: 1rem">
                    @foreach ($welcome['check'] as $k => $v)<dt class="font-semibold">{{ $k }}</dt><dd class="break-words">{{ $v }}</dd>@endforeach
                </dl>
                <form method="post" action="/admin/subscribers/mail-test" class="mt-2">@csrf<button type="submit" class="{{ \App\Support\Ui::button('secondary') }}">Test the mail login (sends nothing)</button></form>
            </details>
        @endif
        @if ($welcome['check'] ?? null)
            <div class="mt-4 border-t border-gold-200 pt-3">
                <h3 class="font-bold text-steel-950">Send it from Gmail</h3>
                @if ($welcome['gmail'])
                    <p class="mt-1 text-sm">Sent from <strong>{{ $welcome['from'] }}</strong> (Gmail).</p>
                    <form method="post" action="/admin/subscribers/gmail" class="mt-2">@csrf<input type="hidden" name="stop" value="1"><button type="submit" class="{{ \App\Support\Ui::button('secondary') }}">Stop using Gmail</button></form>
                @endif
                <form method="post" action="/admin/subscribers/gmail" class="mt-2 flex flex-wrap items-end gap-2" autocomplete="off">
                    @csrf
                    <label class="grid gap-1 text-sm font-semibold text-steel-900">Gmail address
                        <input type="email" name="gmail" required maxlength="190" placeholder="name@gmail.com" value="{{ $welcome['gmail'] ? $welcome['from'] : '' }}" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 px-3 font-normal" style="width: 16rem">
                    </label>
                    <label class="grid gap-1 text-sm font-semibold text-steel-900">Google app password
                        <input type="password" name="app_password" autocomplete="new-password" required maxlength="100" placeholder="16 letters" class="min-h-11 rounded-[var(--radius-control)] border border-steel-500 px-3 font-normal" style="width: 12rem">
                    </label>
                    <button type="submit" class="{{ \App\Support\Ui::button('primary') }}">Save and test</button>
                </form>
                <p class="mt-1 text-xs text-steel-700">Not your normal Gmail password: create an <strong>app password</strong> at <a class="underline" href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener">myaccount.google.com/apppasswords</a> (2-Step Verification must be on), name it "JFL Solar website" and copy the 16 letters. Saved encrypted and never shown again. Gmail sends up to about 500 emails a day.</p>
            </div>
        @endif
    </section>
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <nav aria-label="Filter subscribers" class="flex flex-wrap gap-2">
            <a href="/admin/subscribers" @if ($show === 'active') aria-current="page" @endif class="{{ $tab }}">Subscribed <span class="tabular">({{ $counts['active'] }})</span></a>
            <a href="/admin/subscribers?show=left" @if ($show === 'left') aria-current="page" @endif class="{{ $tab }}">Unsubscribed <span class="tabular">({{ $counts['left'] }})</span></a>
        </nav>
        <a href="/admin/subscribers/export" class="{{ \App\Support\Ui::button('primary') }}">Download list (CSV)</a>
    </div>
    @if (! $rows || $rows->isEmpty())
        <p class="rounded-[var(--radius-panel)] border border-dashed border-steel-300 bg-white p-8 text-center text-steel-700">{{ $show === 'active' ? 'No subscribers yet.' : 'No one has unsubscribed.' }}</p>
    @else
        <ul class="divide-y divide-steel-200 rounded-[var(--radius-panel)] border border-steel-200 bg-white">
            @foreach ($rows as $r)
                <li class="flex flex-wrap items-baseline justify-between gap-2 p-4">
                    <span class="font-semibold text-steel-950 break-all">{{ $r->email }}@if ($r->name) <span class="font-normal text-steel-700">· {{ $r->name }}</span>@endif</span>
                    <span class="text-sm text-steel-600">{{ \App\Support\Newsletter::SOURCES[$r->source] ?? $r->source }} · {{ \Illuminate\Support\Carbon::parse($show === 'active' ? $r->subscribed_at : $r->unsubscribed_at)->timezone('Asia/Manila')->format('j M Y') }}</span>
                </li>
            @endforeach
        </ul>
        <div class="mt-4">{{ $rows->links() }}</div>
    @endif
</x-admin.layout>
