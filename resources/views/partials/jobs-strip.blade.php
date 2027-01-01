{{-- Top of every page, above the main menu: the "Job openings" line, whenever there is no holiday greeting (see App\Support\Holiday). --}}
@if (! \App\Support\Holiday::season())
    @include('partials.job-opening-strip', ['class' => 'border-t-0'])
@endif
