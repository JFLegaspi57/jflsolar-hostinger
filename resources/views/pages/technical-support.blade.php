@php
    use App\Support\Contact;
    use App\Support\Site;
    use App\Support\Ui;
    $channels = collect(Contact::channels($settings))->whereIn('key', ['phone', 'whatsapp', 'viber']);
    $card = 'rounded-[var(--radius-panel)] border border-steel-200 bg-white p-6';
    $ic = 'inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-gold-500 text-steel-950';
    $helps = [
        ['tools', 'Installation guidance', 'Wiring, mounting and protection questions while you install the equipment you bought from us.'],
        ['battery', 'Inverter and battery settings', 'Parameter settings so your inverter and 51.2V battery work together the way you use power.'],
        ['bolt', 'Troubleshooting', 'Error codes, alarms, a system that stopped charging or exporting: we help you find the cause.'],
        ['chart', 'Monitoring app', 'Connecting your inverter to its monitoring app so you can see your production and usage.'],
    ];
@endphp
<x-site-layout title="Technical Support" path="/technical-support" :reviews-above-footer="false"
    description="JFL Solar technical support for customers who bought their Solar PV equipment from us: installation guidance, inverter and battery settings, troubleshooting. Monday to Saturday.">
    <x-page-hero eyebrow="About us" title="Technical Support"
        intro="Bought your materials from JFL Solar? Our free technical support helps you install, set up and troubleshoot your Solar PV System."
        image="/images/services-rooftop-1280.jpg" srcset="/images/services-rooftop-640.jpg 640w, /images/services-rooftop-960.jpg 960w, /images/services-rooftop-1280.jpg 1280w"
        imageAlt="JFL Solar installer walking along a newly installed rooftop solar array under a blue sky" focus="45% 55%" flip />

    <x-section labelledby="hours-title">
        <div class="grid gap-6 lg:grid-cols-2">
            <section class="{{ $card }}" aria-labelledby="hours-title">
                <h2 id="hours-title" class="flex items-center gap-3 text-2xl font-extrabold text-steel-950"><span class="{{ $ic }}"><x-icon name="check" class="size-5" /></span>Support hours</h2>
                <dl class="mt-5 space-y-3 text-steel-800">
                    <div class="flex justify-between gap-4 border-b border-steel-200 pb-3"><dt class="font-semibold">Monday to Friday</dt><dd class="tabular">8:30 AM to 5:00 PM</dd></div>
                    <div class="flex justify-between gap-4 border-b border-steel-200 pb-3"><dt class="font-semibold">Saturday</dt><dd class="tabular">8:30 AM to 3:00 PM</dd></div>
                    <div class="flex justify-between gap-4"><dt class="font-semibold">Sunday</dt><dd>Closed</dd></div>
                </dl>
                <p class="mt-4 text-sm text-steel-600">Philippine time. Our engineers rest on weekends, so messages sent outside these hours are answered on the next working day.</p>
            </section>
            <section class="{{ $card }}" aria-labelledby="reach-title">
                <h2 id="reach-title" class="flex items-center gap-3 text-2xl font-extrabold text-steel-950"><span class="{{ $ic }}"><x-icon name="phone" class="size-5" /></span>How to reach us</h2>
                <ul class="mt-4 space-y-2">
                    @foreach ($channels as $c)
                        <li>
                            <a href="{{ $c['href'] }}" @if ($c['external']) target="_blank" rel="noopener noreferrer" @endif class="flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-2 hover:bg-steel-50">
                                <x-icon :name="$c['key'] === 'phone' ? 'phone' : 'chat'" class="size-5 text-gold-800" />
                                <span><span class="block text-sm text-steel-600">{{ $c['label'] }}</span><span class="block font-semibold tabular">{{ $c['detail'] }}</span></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-4 text-sm text-steel-600">A dedicated technical support team is coming soon.</p>
            </section>
        </div>
    </x-section>

    <x-section tone="muted" labelledby="help-title">
        <x-section-heading id="help-title" eyebrow="What we help with" title="Free for customers who buy from us" />
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @foreach ($helps as [$icon, $t, $b])
                <section class="{{ $card }}">
                    <h3 class="flex items-center gap-3 text-lg font-bold text-steel-950"><span class="{{ $ic }}"><x-icon :name="$icon" class="size-5" /></span>{{ $t }}</h3>
                    <p class="mt-2 text-steel-700">{{ $b }}</p>
                </section>
            @endforeach
        </div>
    </x-section>

    <x-section labelledby="ready-title">
        <x-section-heading id="ready-title" eyebrow="Before you message us" title="Have these ready" />
        <ul class="mt-8 grid max-w-3xl gap-3 text-steel-800">
            <li class="flex gap-3"><x-icon name="check" class="mt-1 size-5 shrink-0 text-gold-800" />Your name and where you bought the equipment (order or receipt).</li>
            <li class="flex gap-3"><x-icon name="check" class="mt-1 size-5 shrink-0 text-gold-800" />The inverter and battery brand, model and serial number.</li>
            <li class="flex gap-3"><x-icon name="check" class="mt-1 size-5 shrink-0 text-gold-800" />Photos or a short video of the display, the error code and the wiring.</li>
            <li class="flex gap-3"><x-icon name="check" class="mt-1 size-5 shrink-0 text-gold-800" />What happened, and when it started.</li>
        </ul>
        <p class="mt-6 max-w-3xl text-sm text-steel-600">Warranty replacements are handled with the supplier. For customers far from Dasmariñas, Cavite, shipping for warranty claims is shouldered by the customer. See also our <a href="/faq" class="font-semibold text-steel-900 underline">frequently asked questions</a>.</p>
    </x-section>
    @include('partials.page-motion')
</x-site-layout>
