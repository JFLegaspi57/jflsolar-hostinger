{{-- Online course graduates card: on the home page (after "How a project works") and at the bottom of the member's Online Course page (["bare" => true]). --}}
    {{-- Congratulations to the online course graduates, highest course grade first (grades: Admin > Online course). --}}
    @php
        // Live list: members with a certificate who passed every lesson, highest grade first (Admin > Online course).
        try { $graduates = array_map(fn ($g) => [$g['name'], $g['date'], $g['place'] ?? ''], \App\Support\CourseResults::graduates()); } catch (\Throwable) { $graduates = []; }
        // Everyone who has started the online course (same live count as the home page's "Online Course Students").
        try { $courseStudents = \App\Support\CourseResults::studentCount(); } catch (\Throwable) { $courseStudents = 0; }
    @endphp
    <style>
        .grad-sec { padding-bottom: 1rem !important; }
        .grad-card { position: relative; overflow: hidden; border-radius: var(--radius-panel); padding: 1.75rem 1.25rem; text-align: center;
            background: radial-gradient(ellipse 80% 70% at 50% 0%, #fff6dc 0%, #fffdf7 55%, #fff 100%); border: 1px solid #ecd9a3; box-shadow: 0 10px 30px -18px rgb(161 98 7 / .45); }
        @media (min-width: 40rem) { .grad-card { padding: 2.5rem 2.5rem 2.25rem; } }
        .grad-card::before { content: ""; position: absolute; inset: 0; pointer-events: none;
            background-image: radial-gradient(circle, #e8c35a 0 1.4px, transparent 2px), radial-gradient(circle, #f3dd9b 0 1px, transparent 1.6px);
            background-size: 120px 90px, 70px 60px; background-position: 15px 20px, 45px 50px; opacity: .55; }
        .grad-card > * { position: relative; }
        .grad-cap { font-size: 2.6rem; line-height: 1; }
        .grad-title { font-family: "Playfair Display", Georgia, "Times New Roman", serif; font-weight: 700; font-size: clamp(1.6rem, 4vw, 2.3rem); line-height: 1.15; color: #1f2a3c; }
        .grad-title em { color: #b8860b; font-style: italic; }
        .grad-list { display: flex; flex-wrap: wrap; justify-content: center; gap: .85rem; margin-top: 1.75rem; }
        .grad-name { flex: 1 1 12.5rem; max-width: 18rem; display: flex; flex-direction: column; align-items: center; gap: .2rem; padding: 1rem .9rem; border-radius: .9rem; background: #fff; border: 1px solid #f0e2b8; box-shadow: 0 4px 14px -8px rgb(31 42 60 / .25); }
        .grad-name strong { font-size: 1.05rem; color: #1f2a3c; line-height: 1.25; }
        .grad-name span { font-size: .8rem; color: #6b5a2e; }
        @media (min-width: 48rem) { .grad-name { flex: 0 1 calc((100% - 1.7rem) / 3); max-width: none; } }
        .grad-place { font-size: .8rem; font-weight: 600; color: #8a6a12; margin-top: .1rem; }
        .grad-medal { font-size: 1.4rem; line-height: 1; }
        .grad-count { display: inline-flex; flex-wrap: wrap; align-items: baseline; justify-content: center; gap: .1rem .45rem; padding: .45rem 1.1rem; border-radius: 999px; background: #1f2a3c; color: #e7e2d4; }
        .grad-count strong { font-size: 1.35rem; font-weight: 800; color: #f3c64d; line-height: 1.1; }
        .grad-count span { font-size: .9rem; }
    </style>
    @if (! empty($bare))
        {{-- Inside a page's own column (the member's Online Course page): no section wrapper. --}}
        <section aria-labelledby="grad-title" class="mt-8">
        <div class="grad-card">
            <div class="grad-cap" aria-hidden="true">🎓</div>
            <h2 id="grad-title" class="grad-title mt-3">Congratulations to our <em>online course graduates!</em></h2>
            @if ($courseStudents > 0)
                <p class="grad-count mt-4"><strong>{{ count($graduates) }}</strong> <span>out of</span> <strong>{{ number_format($courseStudents) }}</strong> <span>students who took the course</span></p>
            @endif
            <p class="mx-auto mt-3 max-w-2xl text-steel-700">These {{ [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten'][count($graduates)] ?? count($graduates) }} students completed all 25 lessons of our online course <strong>"The Fundamentals of Solar PV System"</strong> on their own and earned their Certificate of Completion. We're proud of you. Keep learning, and see you in the field!</p>
            <ul class="grad-list">
                @foreach ($graduates as [$name, $date, $place])
                    <li class="grad-name"><span class="grad-medal" aria-hidden="true">🏅</span><strong>{{ $name }}</strong>@if ($place)<span class="grad-place">📍 {{ $place }}</span>@endif<span>Completed {{ $date }}</span></li>
                @endforeach
            </ul>
            @unless (! empty($bare))
            <p class="mt-6 text-steel-700">Want to be next? The course is open to all members. <a href="/account/course" class="font-semibold text-steel-950 underline">Start the online course →</a></p>
            @endunless
            <p class="mt-2 text-sm font-semibold text-steel-600">— JFL Solar Team</p>
        </div>
        </section>
    @else
    <x-section labelledby="grad-title" class="grad-sec">
        <div class="grad-card">
            <div class="grad-cap" aria-hidden="true">🎓</div>
            <h2 id="grad-title" class="grad-title mt-3">Congratulations to our <em>online course graduates!</em></h2>
            @if ($courseStudents > 0)
                <p class="grad-count mt-4"><strong>{{ count($graduates) }}</strong> <span>out of</span> <strong>{{ number_format($courseStudents) }}</strong> <span>students who took the course</span></p>
            @endif
            <p class="mx-auto mt-3 max-w-2xl text-steel-700">These {{ [1 => 'one', 2 => 'two', 3 => 'three', 4 => 'four', 5 => 'five', 6 => 'six', 7 => 'seven', 8 => 'eight', 9 => 'nine', 10 => 'ten'][count($graduates)] ?? count($graduates) }} students completed all 25 lessons of our online course <strong>"The Fundamentals of Solar PV System"</strong> on their own and earned their Certificate of Completion. We're proud of you. Keep learning, and see you in the field!</p>
            <ul class="grad-list">
                @foreach ($graduates as [$name, $date, $place])
                    <li class="grad-name"><span class="grad-medal" aria-hidden="true">🏅</span><strong>{{ $name }}</strong>@if ($place)<span class="grad-place">📍 {{ $place }}</span>@endif<span>Completed {{ $date }}</span></li>
                @endforeach
            </ul>
            @unless (! empty($bare))
            <p class="mt-6 text-steel-700">Want to be next? The course is open to all members. <a href="/account/course" class="font-semibold text-steel-950 underline">Start the online course →</a></p>
            @endunless
            <p class="mt-2 text-sm font-semibold text-steel-600">— JFL Solar Team</p>
        </div>
    </x-section>
    @endif
