{{-- "Job openings" link line (top of every page, above the main menu, via partials.jobs-strip).
     To stop showing it when the job is filled, set Site::JOB_OPENING_STRIP to false. --}}
@if (\App\Support\Site::JOB_OPENING_STRIP)
    <a href="/job-opening" class="job-strip group block border-y border-gold-500/60 bg-steel-950 text-white no-underline hover:bg-steel-900 {{ $class ?? '' }}">
        <span class="mx-auto flex max-w-[76rem] flex-wrap items-center justify-center gap-x-3 gap-y-1 px-4 py-3 text-center text-sm sm:text-base">
            <span class="rounded-full bg-gold-500 px-2.5 py-0.5 text-xs font-extrabold tracking-wide text-steel-950 uppercase">Job openings</span>
            <span class="font-semibold">Hands-on Solar PV Site Engineer · Sales Assistant · Installer Driver</span>
            <span class="hidden text-steel-200 sm:inline">Full-time in Dasmariñas, Cavite</span>
            <span class="font-bold text-gold-400 underline decoration-2 underline-offset-4 group-hover:text-gold-300">View job openings →</span>
        </span>
    </a>
@endif
