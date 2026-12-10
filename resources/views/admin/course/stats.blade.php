{{-- Admin → Online course: how many members have started the course, how far they got, and how many reached each lesson. --}}
@php
    $s = $stats;
    $pct = fn ($n, $of) => $of > 0 ? (int) round($n / $of * 100) : 0;
    $tile = 'border-radius:var(--radius-panel);border:1px solid var(--color-steel-200);padding:.75rem 1rem;background:var(--color-steel-50)';
    $maxOpened = max(1, collect($s['lessons'])->max('opened'));
@endphp
<section class="mb-6 border border-steel-200 bg-white p-4 sm:p-6" style="border-radius:var(--radius-panel)" aria-labelledby="stats-h">
    <h2 id="stats-h" class="text-lg font-bold text-steel-950">Who is taking the course</h2>
    <p class="mt-1 text-sm text-steel-700">Live numbers from the members' course records. "Started" means the member has opened at least one lesson. A lesson is passed with at least {{ \App\Support\CourseResults::PASS_PERCENT }}% in its "Check your understanding" questions.</p>

    @php $qs = \App\Support\CourseQuiz::todayStats(); @endphp
    <p class="mt-3 text-sm" style="{{ $qs['failed'] ? 'color:#9a3412' : '' }}"><strong>Answer checks today:</strong> {{ number_format($qs['checked']) }} checked{{ $qs['failed'] ? ', '.number_format($qs['failed']).' could not be checked even after 3 tries' : ', none failed' }}{{ ($qs['retried'] ?? 0) ? ' ('.number_format($qs['retried']).' '.(($qs['retried'] ?? 0) === 1 ? 'try' : 'tries').' went wrong and worked on the next try; the student still got a result)' : '' }}.@if ($qs['problem']) <span class="text-steel-700">Last problem: {{ $qs['problem'] }}</span>@endif</p>
    <div class="mt-4 grid gap-3" style="grid-template-columns:repeat(auto-fit,minmax(10rem,1fr))">
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Started the course</div><div class="text-2xl font-bold text-steel-950 tabular">{{ number_format($s['started']) }}</div><div class="text-sm text-steel-600">{{ $pct($s['started'], $s['members']) }}% of {{ number_format($s['members']) }} members</div></div>
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Not started yet</div><div class="text-2xl font-bold text-steel-950 tabular">{{ number_format($s['notStarted']) }}</div><div class="text-sm text-steel-600">{{ $pct($s['notStarted'], $s['members']) }}% of members</div></div>
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Started in the last 7 days</div><div class="text-2xl font-bold text-steel-950 tabular">{{ number_format($s['startedWeek']) }}</div></div>
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Passed at least 1 lesson</div><div class="text-2xl font-bold text-steel-950 tabular">{{ number_format($s['passedAny']) }}</div><div class="text-sm text-steel-600">best so far: {{ $s['maxPassed'] }} of {{ count($s['lessons']) }} lessons</div></div>
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Passed every lesson</div><div class="text-2xl font-bold text-steel-950 tabular">{{ number_format($s['passedAll']) }}</div></div>
    </div>

    @php $tm = $s['timing']; $dur = fn ($x) => \App\Support\CourseResults::duration($x); @endphp
    <h3 class="mt-6 font-bold text-steel-950">How long students take</h3>
    <p class="mt-1 text-sm text-steel-700">A lesson counts from the moment the student first opened it until the answer check that passed it. The whole course counts from the first lesson opened until the last lesson passed, for students who passed every lesson. "Typical" is the middle value (half are faster, half slower), which is not pulled up by students who left a lesson for weeks.</p>
    <div class="mt-3 grid gap-3" style="grid-template-columns:repeat(auto-fit,minmax(13rem,1fr))">
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Average time to finish a lesson</div><div class="text-2xl font-bold text-steel-950 tabular">{{ $dur($tm['lessonAvg']) }}</div><div class="text-sm text-steel-600">@if ($tm['lessonCount']) typical: {{ $dur($tm['lessonMedian']) }} · from {{ number_format($tm['lessonCount']) }} passed {{ $tm['lessonCount'] === 1 ? 'lesson' : 'lessons' }} @else no lesson passed yet @endif</div></div>
        <div style="{{ $tile }}"><div class="text-sm text-steel-700">Average time to finish the whole course</div><div class="text-2xl font-bold text-steel-950 tabular">{{ $dur($tm['courseAvg']) }}</div><div class="text-sm text-steel-600">@if ($tm['courseCount']) typical: {{ $dur($tm['courseMedian']) }} · from {{ number_format($tm['courseCount']) }} {{ $tm['courseCount'] === 1 ? 'student' : 'students' }} who passed every lesson @else nobody has passed every lesson yet @endif</div></div>
    </div>

    <h3 class="mt-6 font-bold text-steel-950">How far the members who started have gone</h3>
    <table class="mt-2 w-full text-sm" style="max-width:34rem">
        @foreach ($s['bands'] as $label => $n)
            <tr class="border-t border-steel-200">
                <td class="py-2 pr-3">{{ $label }} opened</td>
                <td class="py-2 pr-3 text-right font-semibold tabular" style="width:4rem">{{ number_format($n) }}</td>
                <td class="py-2" style="width:45%"><span aria-hidden="true" style="display:block;height:.55rem;border-radius:999px;background:var(--color-steel-200);overflow:hidden"><span style="display:block;height:100%;width:{{ $pct($n, max(1, $s['started'])) }}%;background:#2563eb"></span></span></td>
            </tr>
        @endforeach
    </table>

    {{-- Students who passed every lesson, with their overall grade (points earned over points possible across all lessons). --}}
    @php $passers = collect($s['ranking'])->where('finished', true)->sortByDesc('grade')->values(); @endphp
    <h3 class="mt-6 font-bold text-steel-950">Online course passers: grades</h3>
    <p class="mt-1 text-sm text-steel-700">Students who passed all lessons, highest grade first. The grade is the points they earned out of all the points possible, across every lesson's questions (a half-correct answer counts half). Each lesson needs {{ \App\Support\CourseResults::PASS_PERCENT }}% to pass.</p>
    @if ($passers->isEmpty())
        <p class="mt-2 text-steel-600">Nobody has passed every lesson yet.</p>
    @else
        @php
            \App\Support\CourseCertificates::ensureTable();
            $certs = \Illuminate\Support\Facades\DB::table('course_certificates')->whereIn('member_id', $passers->pluck('id')->all())->get()->keyBy('member_id');
            $paidN = $certs->whereNotNull('paid_at')->count();
            $unpaidN = $passers->count() - $paidN;
        @endphp
        <p class="mt-2 text-sm"><span class="rounded bg-ok-50 px-2 py-0.5 font-semibold text-ok-700">Certificate paid: {{ $paidN }}</span> <span class="ml-1 rounded bg-danger-50 px-2 py-0.5 font-semibold text-danger-700">Not paid yet: {{ $unpaidN }}</span></p>
        <div class="mt-2 overflow-x-auto"><table class="w-full text-sm">
            <tr class="text-left text-steel-600"><th class="py-1 pr-3">#</th><th class="pr-3">Student</th><th class="pr-3 text-right">Grade</th><th class="pr-3">Rating</th><th class="pr-3">Completed</th><th class="pr-3">Finished in</th><th class="pr-3">Certificate</th></tr>
            @foreach ($passers as $i => $p)
                @php $g = (float) $p['grade']; $rating = $g >= 95 ? ['Outstanding', 'text-ok-700'] : ($g >= 85 ? ['Very good', 'text-ok-700'] : ($g >= 75 ? ['Good', 'text-steel-900'] : ['Passed', 'text-steel-700'])); @endphp
                <tr class="border-t border-steel-200">
                    <td class="py-2 pr-3 tabular text-steel-600">{{ $i + 1 }}</td>
                    <td class="py-2 pr-3"><a class="font-semibold underline" href="/admin/members/{{ $p['id'] }}">{{ $p['name'] ?: $p['email'] }}</a></td>
                    <td class="pr-3 text-right tabular text-base font-extrabold">{{ number_format($g, 1) }}%</td>
                    <td class="pr-3 font-semibold {{ $rating[1] }}">{{ $rating[0] }}</td>
                    <td class="pr-3 whitespace-nowrap text-steel-700">{{ $p['finishedAt'] ? \Illuminate\Support\Carbon::parse($p['finishedAt'])->timezone('Asia/Manila')->format('j M Y') : '—' }}</td>
                    <td class="pr-3 whitespace-nowrap text-steel-700">{{ \App\Support\CourseResults::duration($p['took']) }}</td>
                    @php $c = $certs->get($p['id']); @endphp
                    <td class="py-2 pr-3 whitespace-nowrap">
                        @if ($c && $c->paid_at)
                            <span class="rounded bg-ok-50 px-2 py-0.5 font-semibold text-ok-700">✓ Paid</span><br><span class="text-xs text-steel-600">{{ \Illuminate\Support\Carbon::parse($c->paid_at)->timezone('Asia/Manila')->format('j M Y') }}</span>
                        @elseif ($c && $c->gcash_ref)
                            <span class="rounded bg-warn-50 px-2 py-0.5 font-semibold text-warn-800">Not paid yet</span><br><span class="text-xs text-steel-600">GCash ref. {{ $c->gcash_ref }} sent, check it</span>
                        @else
                            <span class="rounded bg-danger-50 px-2 py-0.5 font-semibold text-danger-700">✗ Not paid</span>@if (! $c)<br><span class="text-xs text-steel-600">No certificate number yet</span>@endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </table></div>
    @endif

    <h3 class="mt-6 font-bold text-steel-950">Members leading the course</h3>
    <p class="mt-1 text-sm text-steel-700">Everyone who has started, ranked by lessons passed, then lessons opened, then the most recent activity. "Started" is the day and time (Philippine time) they first opened a lesson; students who passed every lesson also show how long they took. Open a name to see the member's full course record.</p>
    @php $rank = $s['ranking']; $row = function ($r, $i) use ($s) {
        $at = $r['at'] ? \Illuminate\Support\Carbon::parse($r['at'])->timezone('Asia/Manila')->format('j M, g:i A') : '—';
        $st = ($r['started'] ?? null) ? \Illuminate\Support\Carbon::parse($r['started'])->timezone('Asia/Manila')->format('D j M Y, g:i A') : '—';
        $took = ($r['took'] ?? null) !== null ? 'Finished in '.\App\Support\CourseResults::duration($r['took']) : '';
        return '<tr class="border-t border-steel-200"><td class="py-2 pr-3 tabular text-steel-600">'.($i + 1).'</td>'
            .'<td class="py-2 pr-3"><a class="font-semibold underline" href="/admin/members/'.$r['id'].'">'.e($r['name'] ?: $r['email']).'</a><br><span class="text-steel-600">'.e($r['email']).'</span></td>'
            .'<td class="pr-3 text-right tabular font-semibold">'.$r['passed'].'</td>'
            .'<td class="pr-3 text-right tabular">'.(($r['grade'] ?? null) !== null ? '<span class="font-semibold">'.number_format($r['grade'], 1).'%</span><br><span class="text-xs text-steel-600">'.$r['graded'].' lesson'.($r['graded'] === 1 ? '' : 's').'</span>' : '—').'</td>'
            .'<td class="pr-3 text-right tabular">'.$r['opened'].'</td>'
            .'<td class="pr-3 tabular">'.($r['last'] ? 'Lesson '.$r['last'] : '—').'</td>'
            .'<td class="pr-3 whitespace-nowrap text-steel-700">'.$st.($took ? '<br><span class="font-semibold text-steel-900">'.e($took).'</span>' : '').'</td>'
            .'<td class="pr-3 whitespace-nowrap text-steel-700">'.$at.'</td>'
            .'<td><form method="post" action="/admin/course/hide/'.$r['id'].'"><input type="hidden" name="_token" value="'.csrf_token().'"><input type="hidden" name="hide" value="1"><button type="submit" class="text-sm underline text-steel-700" title="Leave this member out of the course numbers and ranking">Hide</button></form></td></tr>';
    }; $head = '<tr class="text-left text-steel-600"><th class="py-1 pr-3">#</th><th class="pr-3">Member</th><th class="pr-3 text-right">Passed</th><th class="pr-3 text-right">Grade</th><th class="pr-3 text-right">Opened</th><th class="pr-3">Last opened</th><th class="pr-3">Started</th><th class="pr-3">Last active</th><th></th></tr>'; @endphp
    @if (! $rank)
        <p class="mt-2 text-steel-600">Nobody has started yet.</p>
    @else
        <div class="mt-2 overflow-x-auto"><table class="w-full text-sm">{!! $head !!}@foreach (array_slice($rank, 0, 20) as $i => $r){!! $row($r, $i) !!}@endforeach</table></div>
        @if (count($rank) > 20)
            <details class="mt-2">
                <summary class="cursor-pointer font-semibold text-steel-900 underline">Show all {{ number_format(count($rank)) }} members who started</summary>
                <div class="mt-2 overflow-x-auto"><table class="w-full text-sm">{!! $head !!}@foreach (array_slice($rank, 20, null, true) as $i => $r){!! $row($r, $i) !!}@endforeach</table></div>
            </details>
        @endif
    @endif

    @if ($s['hidden'])
        <details class="mt-3 text-sm">
            <summary class="cursor-pointer font-semibold text-steel-900">Hidden from the course progress and from "Online now" ({{ count($s['hidden']) }})</summary>
            <ul class="mt-2">
                @foreach ($s['hidden'] as $h)
                    <li class="flex flex-wrap items-center gap-2 py-1">{{ $h['name'] ?: $h['email'] }} <span class="text-steel-600">{{ $h['email'] }}</span>
                        <form method="post" action="/admin/course/hide/{{ $h['id'] }}">@csrf<input type="hidden" name="hide" value="0"><button type="submit" class="underline">Show again</button></form></li>
                @endforeach
            </ul>
        </details>
    @endif

    <details class="mt-6">
        <summary class="cursor-pointer font-bold text-steel-950">Members per lesson (where they stop, and how long each lesson takes)</summary>
        <div class="mt-2 overflow-x-auto"><table class="w-full text-sm">
            <tr class="text-left text-steel-600"><th class="py-1 pr-3">Lesson</th><th class="pr-3 text-right">Opened</th><th class="pr-3 text-right">Passed</th><th class="pr-3 text-right">Average time to pass</th><th style="width:25%"></th></tr>
            @foreach ($s['lessons'] as $l)
                <tr class="border-t border-steel-200">
                    <td class="py-2 pr-3">{{ $l['number'] }}. {{ \Illuminate\Support\Str::limit($l['title'], 70) }}</td>
                    <td class="pr-3 text-right tabular">{{ number_format($l['opened']) }}</td>
                    <td class="pr-3 text-right tabular">{{ number_format($l['passed']) }}</td>
                    <td class="pr-3 text-right tabular whitespace-nowrap">{{ \App\Support\CourseResults::duration($l['avg'] ?? null) }}</td>
                    <td><span aria-hidden="true" style="display:block;height:.55rem;border-radius:999px;background:var(--color-steel-200);overflow:hidden"><span style="display:block;height:100%;width:{{ $pct($l['opened'], $maxOpened) }}%;background:#2563eb"></span></span></td>
                </tr>
            @endforeach
        </table></div>
    </details>
    <p class="mt-4 text-sm"><a href="/admin/members" class="underline">See each member's progress in Members</a></p>
</section>
