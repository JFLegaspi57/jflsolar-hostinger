@php
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5';
    $max = max(1, ...array_column($daily, 'unique'));
    $fmt = fn ($n) => number_format($n);
@endphp
<x-admin.layout title="Visitors">
    <x-admin.page-title title="Visitors"
        intro="How many people visit the public website. Each browser is counted once per day. Robots, admin pages and signed-in staff are not counted. Times are Philippine time; weeks run Monday to Sunday." />

    @php
        $nowList = \App\Support\Visitors::onlineNow();
        $nowMembers = \App\Support\Members::online();
        $nowAll = max(count($nowList), $nowMembers->count());
        $peak = \App\Support\Visitors::peakOnline($nowAll);
        $dur = fn ($s) => $s >= 3600 ? intdiv($s, 3600).'h '.intdiv($s % 3600, 60).'m' : ($s >= 60 ? intdiv($s, 60).'m '.($s % 60).'s' : $s.'s');
    @endphp
    {{-- On the website right now (a page opened in the last 15 minutes). Refreshes itself every 20 seconds. --}}
    <section aria-labelledby="now-title" class="{{ $card }} mb-6" style="border-color:#7dd3fc;background:#f0f9ff" data-online-now>
        <h2 id="now-title" class="flex items-center gap-2 text-sm font-semibold tracking-wide text-steel-700 uppercase">
            <span aria-hidden="true" style="display:inline-block;width:10px;height:10px;border-radius:50%;background:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.25)"></span>
            On the website now
        </h2>
        <div class="mt-3 grid grid-cols-3 gap-4">
            <div><p class="text-4xl font-extrabold text-steel-950 tabular">{{ $fmt($nowAll) }}</p><p class="text-sm text-steel-600">total</p></div>
            <div><p class="text-4xl font-extrabold text-gold-800 tabular">{{ $fmt($nowMembers->count()) }}</p><p class="text-sm text-steel-600">members</p></div>
            <div><p class="text-4xl font-extrabold text-steel-950 tabular">{{ $fmt(max(0, $nowAll - $nowMembers->count())) }}</p><p class="text-sm text-steel-600">non-members</p></div>
        </div>
        @if ($peak['n'] > 0)
            <p class="mt-3 text-sm text-steel-700"><span class="font-semibold text-steel-900">Record:</span> {{ $fmt($peak['n']) }} on the website at the same time@if ($peak['at']), on {{ $peak['at'] }}@endif.</p>
        @endif

        @if ($nowMembers->isNotEmpty())
            <h3 class="mt-5 text-sm font-bold text-steel-900">Members online</h3>
            <ul class="mt-1 divide-y divide-steel-200 text-sm">
                @foreach ($nowMembers as $m)
                    <li class="flex flex-wrap items-baseline justify-between gap-x-4 py-1.5">
                        <span class="font-semibold text-steel-950">{{ $m->name }}</span>
                        <span class="text-steel-600">{{ $m->last_place ?: 'Unknown place' }} · {{ $m->last_path ?: 'signed in' }} · {{ $m->last_seen->diffForHumans(null, true) }} ago</span>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($nowList)
            <h3 class="mt-5 text-sm font-bold text-steel-900">Everyone on the site</h3>
            <div class="mt-1 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs tracking-wide text-steel-500 uppercase"><tr><th class="py-1.5 pr-4 font-semibold">From</th><th class="py-1.5 pr-4 font-semibold">Time on site today</th><th class="py-1.5 pr-4 font-semibold">Since</th><th class="py-1.5 pr-4 font-semibold">Pages</th><th class="py-1.5 pr-4 font-semibold">Now on</th></tr></thead>
                    <tbody class="divide-y divide-steel-200">
                        @foreach ($nowList as $v)
                            <tr>
                                <td class="py-1.5 pr-4 font-semibold text-steel-950">{{ $v['place'] }}</td>
                                <td class="py-1.5 pr-4 tabular">{{ $dur($v['seconds']) }}</td>
                                <td class="py-1.5 pr-4 tabular text-steel-600">{{ $v['since'] }}</td>
                                <td class="py-1.5 pr-4 tabular">{{ $v['pages'] }}</td>
                                <td class="py-1.5 pr-4 text-steel-700"><span class="break-all">{{ $v['path'] }}</span> <span class="text-steel-500">· {{ $v['last'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <p class="mt-3 text-xs text-steel-500">People who opened a page in the last {{ \App\Support\Members::ONLINE_MINUTES }} minutes; places are approximate. Updates by itself every 20 seconds. Last checked {{ now()->timezone('Asia/Manila')->format('g:i:s A') }}.</p>
    </section>
    <script>
    (() => {
        const tick = async () => {
            const box = document.querySelector('[data-online-now]'); if (!box || document.hidden) return;
            try {
                const html = await (await fetch(location.pathname + location.search, { cache: 'no-store', credentials: 'same-origin' })).text();
                const fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('[data-online-now]');
                if (fresh) box.innerHTML = fresh.innerHTML;
            } catch (e) {}
        };
        setInterval(tick, 20000);
    })();
    </script>

    <section aria-label="Visitor totals" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($periods as $p)
            <div class="{{ $card }}">
                <h2 class="text-sm font-semibold tracking-wide text-steel-600 uppercase">{{ $p['label'] }}</h2>
                <p class="text-xs text-steel-500">{{ $p['range'] }}</p>
                <p class="mt-3 text-4xl font-extrabold text-steel-950 tabular">{{ $fmt($p['unique']) }}</p>
                <p class="text-sm text-steel-600">unique visitors</p>
                <dl class="mt-4 grid grid-cols-2 gap-2 border-t border-steel-200 pt-3 text-sm">
                    <div><dt class="text-steel-600">New</dt><dd class="text-lg font-bold text-steel-950 tabular">{{ $fmt($p['new']) }}</dd></div>
                    <div><dt class="text-steel-600">Returning</dt><dd class="text-lg font-bold text-gold-800 tabular">{{ $fmt($p['returning']) }}</dd></div>
                </dl>
            </div>
        @endforeach
    </section>

    <p class="mt-4 text-sm text-steel-600"><strong class="text-steel-900">New</strong> = first visit ever falls in that period. <strong class="text-steel-900">Returning</strong> = visited in that period and had already visited before it. All-time visitors so far: <strong class="text-steel-900 tabular">{{ $fmt($allTime) }}</strong>.</p>

    <section class="{{ $card }} mt-8" aria-labelledby="places-title">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 id="places-title" class="text-lg font-bold text-steel-950">Visitor details</h2>
            <nav aria-label="Period" class="flex flex-wrap gap-2">
                @foreach ($periods as $p)
                    <a href="/admin/visitors?period={{ $p['key'] }}#places-title" @if ($p['key'] === $placesPeriod['key']) aria-current="page" @endif
                        class="inline-flex min-h-9 items-center rounded-full border px-3 text-sm font-semibold {{ $p['key'] === $placesPeriod['key'] ? 'border-steel-900 bg-steel-900 text-white' : 'border-steel-300 text-steel-800 hover:border-steel-900' }}">{{ $p['label'] }}</a>
                @endforeach
            </nav>
        </div>
        <p class="mt-1 text-sm text-steel-600">Everything below is for <strong class="text-steel-900">{{ $placesPeriod['label'] }}</strong> ({{ $placesPeriod['range'] }}). Choose another period with the buttons.</p>

        <h3 class="mt-8 border-t border-steel-200 pt-6 text-base font-bold text-steel-950">Where visitors come from</h3>
        <p class="text-sm text-steel-600">Unique visitors · approximate, from each visitor's internet address</p>
        <div class="mt-5 grid gap-8 md:grid-cols-2">
            @foreach ([['Countries', $places['countries'], fn ($r) => $r['name']], ['Cities', $places['cities'], fn ($r) => $r['city'].($r['country'] && $r['city'] !== 'Unknown' ? ', '.$r['country'] : ($r['country'] ? ' ('.$r['country'].')' : ''))]] as [$title, $rows, $label])
                @php $top = max(1, ...array_column($rows, 'visitors') ?: [1]); @endphp
                <div>
                    <h3 class="text-sm font-semibold tracking-wide text-steel-600 uppercase">{{ $title }}</h3>
                    @if ($rows)
                        <ul class="mt-3 space-y-2">
                            @foreach ($rows as $r)
                                <li class="text-sm">
                                    <div class="flex justify-between gap-3"><span class="text-steel-900">@if ($title === 'Cities')<a class="underline" href="/admin/visitors?period={{ $placesPeriod['key'] }}&city={{ urlencode($r['city']) }}#city-check">{{ $label($r) }}</a>@else{{ $label($r) }}@endif</span><span class="font-semibold text-steel-950 tabular">{{ $fmt($r['visitors']) }}</span></div>
                                    <div class="mt-1 overflow-hidden rounded bg-steel-100" style="height: 6px"><div class="bg-gold-500" style="height: 100%; width: {{ round($r['visitors'] / $top * 100, 1) }}%"></div></div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-3 text-sm text-steel-600">No visits in this period yet.</p>
                    @endif
                </div>
            @endforeach
        </div>
        <p class="mt-5 text-xs text-steel-500">
            @if ($geo['ready'])
                Location data: {{ $geo['edition'] ?? '' }} edition, updated monthly.
            @else
                Location data is being downloaded; places appear for visits counted after it is ready. Earlier visits show as “Unknown”.
            @endif
            <a href="{{ \App\Support\GeoIp::ATTRIBUTION_URL }}" target="_blank" rel="noopener" class="underline">IP Geolocation by DB-IP</a> (CC BY 4.0).
        </p>

        @php
            $act = $activity;
            $dur = fn ($s) => \App\Support\Visitors::duration($s);
            $topViews = max(1, ...(array_column($act['pages'], 'views') ?: [1]));
            $topHour = max(1, ...$act['hours']);
            $topBucket = max(1, ...array_values($act['visits']['buckets']));
            $hourLabel = fn ($h) => ($h % 12 === 0 ? 12 : $h % 12).($h < 12 ? ' AM' : ' PM');
        @endphp

        {{-- Pages --}}
        <h3 class="mt-8 border-t border-steel-200 pt-6 text-base font-bold text-steel-950">Most viewed pages</h3>
        <p class="text-sm text-steel-600">{{ $fmt($act['views']) }} page views. “Avg. time” is how long the page was on screen.</p>
        @if ($act['pages'])
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-steel-600">
                        <tr><th scope="col" class="py-2 pr-4 font-semibold">Page</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Views</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Visitors</th><th scope="col" class="py-2 pr-4 text-right font-semibold whitespace-nowrap">Avg. time</th><th scope="col" class="py-2" style="width: 30%"><span class="sr-only">Chart</span></th></tr>
                    </thead>
                    <tbody class="divide-y divide-steel-200">
                        @foreach ($act['pages'] as $pg)
                            <tr>
                                <th scope="row" class="py-2 pr-4 text-left font-normal"><a href="{{ $pg['path'] }}" target="_blank" rel="noopener" class="text-steel-900 hover:underline">{{ $pg['label'] }}</a></th>
                                <td class="py-2 pr-4 text-right font-semibold text-steel-950 tabular">{{ $fmt($pg['views']) }}</td>
                                <td class="py-2 pr-4 text-right text-steel-700 tabular">{{ $fmt($pg['visitors']) }}</td>
                                <td class="py-2 pr-4 text-right text-steel-700 tabular whitespace-nowrap">{{ $dur($pg['avg']) }}</td>
                                <td class="py-2" aria-hidden="true"><div class="overflow-hidden rounded bg-steel-100" style="height: 8px"><div class="bg-steel-900" style="height: 100%; width: {{ round($pg['views'] / $topViews * 100, 1) }}%"></div></div></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="mt-3 text-sm text-steel-600">No page views in this period yet.</p>
        @endif

        {{-- Visit length --}}
        <h3 class="mt-8 border-t border-steel-200 pt-6 text-base font-bold text-steel-950">How long visits last</h3>
        <p class="text-sm text-steel-600">One visit = one visitor on one day, adding up the time on every page they viewed.</p>
        @if ($act['visits']['measured'])
            <dl class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div><dt class="text-sm text-steel-600">Average visit</dt><dd class="text-2xl font-extrabold text-steel-950 tabular">{{ $dur($act['visits']['average']) }}</dd></div>
                <div><dt class="text-sm text-steel-600">Typical visit (middle)</dt><dd class="text-2xl font-extrabold text-steel-950 tabular">{{ $dur($act['visits']['median']) }}</dd></div>
                <div><dt class="text-sm text-steel-600">Visits measured</dt><dd class="text-2xl font-extrabold text-steel-950 tabular">{{ $fmt($act['visits']['measured']) }}</dd></div>
            </dl>
            <ul class="mt-5 space-y-2">
                @foreach ($act['visits']['buckets'] as $label => $n)
                    <li class="grid items-center gap-3 text-sm" style="grid-template-columns: 8.5rem 1fr 2.5rem">
                        <span class="text-steel-800">{{ $label }}</span>
                        <span class="overflow-hidden rounded bg-steel-100" style="height: 10px"><span class="block bg-gold-500" style="height: 100%; width: {{ round($n / $topBucket * 100, 1) }}%"></span></span>
                        <span class="text-right font-semibold text-steel-950 tabular">{{ $fmt($n) }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="mt-3 text-sm text-steel-600">No visit times measured in this period yet. Times are measured from now on, when visitors leave or switch away from a page.</p>
        @endif

        {{-- Time of day --}}
        <h3 class="mt-8 border-t border-steel-200 pt-6 text-base font-bold text-steel-950">Time of day</h3>
        <p class="text-sm text-steel-600">Page views by hour, Philippine time.</p>
        @if (array_sum($act['hours']))
            <div class="mt-4 overflow-x-auto">
                <div class="flex items-end gap-1" style="height: 140px; min-width: 520px" role="img" aria-label="Busiest hour: {{ $hourLabel(array_search(max($act['hours']), $act['hours'])) }}">
                    @foreach ($act['hours'] as $h => $n)
                        <div class="flex flex-1 flex-col items-center justify-end gap-1" style="height: 100%" title="{{ $hourLabel($h) }}: {{ $n }} views">
                            <span class="text-steel-700 tabular" style="font-size: 10px">{{ $n ?: '' }}</span>
                            <span class="block w-full {{ $n === max($act['hours']) ? 'bg-gold-500' : 'bg-steel-900' }}" style="height: {{ $n ? max(3, round($n / $topHour * 100)) : 0 }}px; border-radius: 3px 3px 0 0"></span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 flex gap-1" style="min-width: 520px" aria-hidden="true">
                    @foreach ($act['hours'] as $h => $n)
                        <span class="flex-1 text-center text-steel-500" style="font-size: 10px">{{ $h % 3 === 0 ? $hourLabel($h) : '' }}</span>
                    @endforeach
                </div>
            </div>
            <p class="mt-3 text-sm text-steel-700">Busiest hour: <strong>{{ $hourLabel(array_search(max($act['hours']), $act['hours'])) }}</strong> ({{ $fmt(max($act['hours'])) }} views).</p>
        @else
            <p class="mt-3 text-sm text-steel-600">No page views in this period yet.</p>
        @endif
    </section>

    <section class="{{ $card }} mt-8" aria-labelledby="daily-title">
        <h2 id="daily-title" class="text-lg font-bold text-steel-950">Last 30 days</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-steel-600">
                    <tr><th scope="col" class="py-2 pr-4 font-semibold">Day</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Unique</th><th scope="col" class="py-2 pr-4 text-right font-semibold">New</th><th scope="col" class="py-2 pr-4 text-right font-semibold">Returning</th><th scope="col" class="w-1/2 py-2"><span class="sr-only">Chart</span></th></tr>
                </thead>
                <tbody class="divide-y divide-steel-200">
                    @foreach ($daily as $d)
                        <tr>
                            <th scope="row" class="py-2 pr-4 text-left font-normal whitespace-nowrap text-steel-800">{{ $d['day']->format('D, M j') }}</th>
                            <td class="py-2 pr-4 text-right font-semibold text-steel-950 tabular">{{ $fmt($d['unique']) }}</td>
                            <td class="py-2 pr-4 text-right text-steel-700 tabular">{{ $fmt($d['new']) }}</td>
                            <td class="py-2 pr-4 text-right text-steel-700 tabular">{{ $fmt($d['returning']) }}</td>
                            <td class="py-2" aria-hidden="true">
                                <div class="flex overflow-hidden rounded bg-steel-100" style="height: 12px; width: {{ round($d['unique'] / $max * 100, 1) }}%; min-width: {{ $d['unique'] ? '4px' : '0' }}">
                                    <span class="bg-steel-900" style="height: 100%; width: {{ $d['unique'] ? round($d['new'] / $d['unique'] * 100, 1) : 0 }}%"></span>
                                    <span class="bg-gold-500" style="height: 100%; flex: 1"></span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mt-3 flex flex-wrap gap-4 text-xs text-steel-600">
            <span class="inline-flex items-center gap-1.5"><span class="inline-block rounded bg-steel-900" style="width: 12px; height: 12px"></span> New</span>
            <span class="inline-flex items-center gap-1.5"><span class="inline-block rounded bg-gold-500" style="width: 12px; height: 12px"></span> Returning</span>
        </p>
    </section>
@if ($cityProfile)
    @php $cp = $cityProfile; $fs = fn ($v) => $v === null ? '—' : \App\Support\Visitors::duration($v); @endphp
    <section id="city-check" class="mt-8 rounded-[var(--radius-panel)] border border-steel-200 bg-white p-5" style="overflow-wrap:anywhere">
        <h2 class="text-xl font-bold text-steel-950">Visitors from {{ $cp['city'] }} · {{ $placesPeriod['label'] ?? '' }}</h2>
        <p class="mt-1 text-sm text-steel-600">For checking whether these are people or robots. Visitors are only counted when the page's script runs in a real browser.</p>
        <ul class="mt-3 space-y-1 text-sm text-steel-900">
            <li>Visitors: <b>{{ $cp['visitors'] }}</b> ({{ $cp['returning'] }} came back on another day)</li>
            <li>Page views: <b>{{ $cp['views'] }}</b> · visitors who opened only 1 page: <b>{{ $cp['onePage'] }}</b> of {{ $cp['withViews'] }}</li>
            <li>Time on page: average {{ $fs($cp['average']) }}, typical {{ $fs($cp['median']) }} · under 5 sec: {{ $cp['under5'] }} of {{ $cp['measured'] }} · no time reported: {{ $cp['noTime'] }}</li>
            <li>Per day: @foreach ($cp['perDay'] as $d => $n){{ \Illuminate\Support\Carbon::parse($d)->format('M j') }}: {{ $n }}@if (! $loop->last), @endif @endforeach</li>
            <li>Pages: @foreach ($cp['pages'] as $pth => $n){{ $pth }} ({{ $n }})@if (! $loop->last), @endif @endforeach</li>
            <li>Hour (PH time) → views: @foreach ($cp['hours'] as $h => $n)@if ($n){{ $h }}:00 ({{ $n }}) @endif @endforeach</li>
        </ul>
        <h3 class="mt-4 text-sm font-semibold uppercase text-steel-600">Latest visitors</h3>
        <ul class="mt-2 space-y-1 text-xs text-steel-800">
            @foreach ($cp['sample'] as $v)
                <li>{{ $v['first'] }} · {{ $v['id'] }} · {{ $v['pages'] }} page(s) · {{ $fs($v['seconds']) }} · {{ $v['path'] }}</li>
            @endforeach
        </ul>
    </section>
@endif
</x-admin.layout>
