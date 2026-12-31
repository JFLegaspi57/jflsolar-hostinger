@props(['plate' => false, 'priority' => false])
{{-- Owner-supplied lockup (no tagline) on a transparent background; on dark surfaces pass plate for the reversed (white) version. --}}
@php $v = $plate ? 'mark-reversed' : 'mark'; @endphp
<a href="/" aria-label="JFL Solar — home" {{ $attributes->merge(['class' => 'inline-flex shrink-0 items-center rounded-[var(--radius-control)]']) }}>
    <img src="/brand/jfl-renewables-{{ $v }}-380.png" srcset="/brand/jfl-renewables-{{ $v }}-190.png 190w, /brand/jfl-renewables-{{ $v }}-380.png 380w, /brand/jfl-renewables-{{ $v }}-570.png 570w"
        sizes="(min-width: 1024px) 190px, (min-width: 640px) 150px, 132px" width="380" height="87" alt=""
        @if ($priority) fetchpriority="high" @else loading="lazy" @endif decoding="async" class="h-auto w-[132px] sm:w-[150px] lg:w-[190px]" />
</a>
