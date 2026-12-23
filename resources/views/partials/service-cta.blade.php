@php use App\Support\Site; use App\Support\Ui; @endphp
{{-- Closing call-to-action shared by the Services sub-pages. $ctaTitle, $ctaText; $ctaChat = true sends questions to WhatsApp/Viber instead of Sales. --}}
@php($wa = ! empty($ctaChat) && $settings->whatsapp_enabled && $settings->whatsapp_e164 ? $settings->whatsapp_e164 : null)
@php($vb = ! empty($ctaChat) && $settings->viber_enabled && $settings->viber_e164 ? $settings->viber_e164 : null)
<x-section :tone="$ctaTone ?? 'cta'" labelledby="svc-cta-title">
    <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
        <div>
            <h2 id="svc-cta-title" class="text-3xl font-extrabold text-steel-950">{{ $ctaTitle }}</h2>
            @if ($wa || $vb)
            <p class="mt-2 max-w-2xl text-steel-800">{{ $ctaText }} Message us on {{ $wa && $vb ? 'WhatsApp or Viber' : ($wa ? 'WhatsApp' : 'Viber') }} at <span class="font-semibold text-steel-950">{{ $settings->messaging_display ?: ($wa ?? $vb) }}</span>. Working hours: 3 PM to 9 PM, Philippine time.</p>
            @else
            <p class="mt-2 max-w-2xl text-steel-800">{{ $ctaText }} Call our Sales team at <a href="{{ Site::telHref($settings->phone_e164) }}" class="font-semibold text-steel-950 underline">{{ $settings->phone_display }}</a>.</p>
            @endif
        </div>
        @if ($wa || $vb)
        <div class="flex flex-wrap gap-3">
            @if ($wa)<a href="{{ Site::whatsappHref($wa) }}" target="_blank" rel="noopener" class="{{ Ui::button('primary', 'lg') }}">WhatsApp</a>@endif
            @if ($vb)<a href="{{ Site::viberHref($vb) }}" class="{{ Ui::button('primary', 'lg') }}">Viber</a>@endif
        </div>
        @else
        <a href="{{ $ctaHref ?? Site::QUOTE_HREF }}" class="{{ Ui::button('primary', 'lg') }}">{{ $ctaButton ?? 'Inquire Now' }}</a>
        @endif
    </div>
    <p class="mt-6 text-sm text-steel-700">See all our <a href="/services" class="font-semibold text-steel-950 underline">services</a>, our <a href="/projects" class="font-semibold text-steel-950 underline">installations</a> and the <a href="/services/supply" class="font-semibold text-steel-950 underline">products we supply</a>.</p>
</x-section>
