@php
    use App\Support\Inquiries;
    use App\Support\Labels;
    $input = 'min-h-12 w-full rounded-[var(--radius-control)] border border-steel-500 bg-white px-3.5 text-base text-steel-950 placeholder:text-steel-600 focus:border-steel-900 aria-[invalid=true]:border-danger-700 aria-[invalid=true]:bg-danger-50/40';
    $v = $values;
    $e = $errors->getMessages();
    $err = fn ($k) => $e[$k][0] ?? null;
    $describe = fn (...$ids) => implode(' ', array_filter($ids)) ?: null;
    $summary = session('inquiry_message');
    $billShown = in_array($v['inquiry_type'], Labels::BILL_RELEVANT, true);
@endphp
<x-site-layout title="Contact and Inquiries" path="/contact" :reviews-above-footer="false" description="Request a quotation for solar installation, consultancy, packages or equipment. Call, message on WhatsApp or Viber, or send an inquiry to JFL Solar.">
    <x-page-hero eyebrow="Contact" title="Inquire now" :intro="trim($settings->service_area.' '.($settings->service_area_note ?? ''))"
        image="/images/contact-site-1280.jpg" srcset="/images/contact-site-640.jpg 640w, /images/contact-site-960.jpg 960w, /images/contact-site-1280.jpg 1280w, /images/contact-site-1600.jpg 1600w"
        imageAlt="Aerial view of a JFL Solar installation covering the roofs of a fenced commercial building" focus="45% 40%" />
    <x-container class="grid gap-12 py-10 sm:py-14 lg:grid-cols-[1.25fr_1fr]">
        <section id="quote" aria-labelledby="quote-title" class="scroll-mt-28">
            <h2 id="quote-title" class="text-2xl font-bold text-steel-950">{{ session('quotation_sent') ? 'Quotation sent' : 'Send an inquiry' }}</h2>
            @if (session('quotation_sent'))
                {{-- Sent from a package quotation ("Send to JFL Solar"). --}}
                @php $pickup = session('quotation_sent') === 'pickup'; $qno = session('quotation_no'); $qpkg = session('quotation_pkg'); @endphp
                <div tabindex="-1" role="status" data-focus-on-load data-quotation-sent class="mt-6 rounded-[var(--radius-panel)] border border-[#b7e2c6] bg-ok-50 p-6 focus:outline-none">
                    <h3 class="flex items-center gap-2 text-xl font-bold text-ok-700"><x-icon name="check" class="size-6" /> Thank you — your quotation was sent to JFL Solar.</h3>
                    @if ($qno || session('quotation_pkg_name'))
                        <p class="mt-2 font-semibold text-steel-900">@if ($qno)Quotation No. {{ $qno }}@endif @if ($qno && session('quotation_pkg_name'))·@endif {{ session('quotation_pkg_name') }}</p>
                    @endif
                    @if ($pickup)
                        <p class="mt-2 text-steel-800">Our Sales team will check stock, prepare the items on your quotation and contact you to confirm your pickup at our Dasmariñas, Cavite warehouse. Full payment is made before release; no cash on delivery.</p>
                    @else
                        <p class="mt-2 text-steel-800">Our Sales team will contact you to confirm the availability of the package and schedule the site ocular inspection. The final price is confirmed in a project proposal after the inspection.</p>
                    @endif
                    <p class="mt-2 text-steel-800">Please keep your PDF copy of the quotation{{ $qno ? ' and mention its number' : '' }} when we get in touch. For urgent concerns, call our Sales team at 0969 471 2098.</p>
                    <p class="mt-4 flex flex-wrap gap-x-6 gap-y-2">
                        @if ($qpkg)<a href="/packages/{{ $qpkg }}" class="font-semibold text-steel-900 underline">Back to the package</a>@endif
                        <a href="/packages" class="font-semibold text-steel-900 underline">View all packages</a>
                    </p>
                </div>
            @elseif (session('inquiry_sent'))
                <div tabindex="-1" role="status" data-focus-on-load class="mt-6 rounded-[var(--radius-panel)] border border-[#b7e2c6] bg-ok-50 p-6 focus:outline-none">
                    <h3 class="flex items-center gap-2 text-xl font-bold text-ok-700"><x-icon name="check" class="size-6" /> Thank you — your inquiry was received.</h3>
                    <p class="mt-2 text-steel-800">We will reply using the contact details you gave. If it is urgent, call or message us.</p>
                    @if (session('inquiry_small'))
                        <div class="mt-5 rounded-[var(--radius-control)] border border-steel-200 bg-white p-4 text-steel-800" data-small-system>
                            <p class="font-bold text-steel-950">Options for a smaller system</p>
                            <p class="mt-1">With a monthly bill below ₱5,000, your home would typically need a system smaller than 6 kW. For that size, buying the equipment from us and having your own electrician or installer put it in is usually the most practical option:</p>
                            <ul class="mt-3 space-y-2">
                                <li><a href="/packages?type=materials" class="font-semibold text-steel-900 underline">Materials Only</a> — inverter, battery and solar panels in one bundle</li>
                                <li><a href="/packages/build-your-own" class="font-semibold text-steel-900 underline">Build Your Own</a> — pick each part and see every price</li>
                                <li><a href="/pv-calculator" class="font-semibold text-steel-900 underline">Free PV Calculator</a> — a first estimate of the system you need</li>
                            </ul>
                            <p class="mt-3">Clients who buy their supplies from us get free technical support, from installation and commissioning up to troubleshooting. <strong class="text-steel-950">Sagot ka namin!</strong></p>
                        </div>
                    @endif
                    <p class="mt-4"><a href="/contact" class="font-semibold text-steel-900 underline">Send another inquiry</a></p>
                </div>
            @else
                {{-- Before the form: point people to the self-service tools that often answer their question faster. --}}
                <div class="mt-4 rounded-[var(--radius-panel)] border border-steel-200 bg-steel-50 p-5" aria-labelledby="before-title">
                    <h3 id="before-title" class="font-bold text-steel-950">Before you send an inquiry</h3>
                    <p class="mt-1 text-sm text-steel-700">These may already have what you need, with today’s prices:</p>
                    <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                        <li class="rounded-[var(--radius-control)] border border-steel-200 bg-white p-4">
                            <a href="/pv-calculator" class="font-semibold text-steel-950 underline underline-offset-2">PV Calculator</a>
                            <p class="mt-1 text-sm text-steel-700">Enter your monthly bill or your appliances to see the system size you need, the parts we have now and what you could save. Free, no sign-up.</p>
                        </li>
                        <li class="rounded-[var(--radius-control)] border border-steel-200 bg-white p-4">
                            <a href="/account/quotation" class="font-semibold text-steel-950 underline underline-offset-2">{{ \App\Support\Quotations::NAME }}</a>
                            <p class="mt-1 text-sm text-steel-700">List the equipment you need with our website prices, add your own items, then save, print or send it to us for a formal quotation. Free for members.</p>
                        </li>
                        <li class="rounded-[var(--radius-control)] border border-steel-200 bg-white p-4">
                            <a href="/products" class="font-semibold text-steel-950 underline underline-offset-2">Products</a>
                            <p class="mt-1 text-sm text-steel-700">Solar panels, inverters, batteries, mounting, cables and protection devices, with prices and availability. Search by brand, model or category.</p>
                        </li>
                        <li class="rounded-[var(--radius-control)] border border-steel-200 bg-white p-4">
                            <a href="/packages" class="font-semibold text-steel-950 underline underline-offset-2">Packages</a>
                            <p class="mt-1 text-sm text-steel-700">Ready-made Solar PV Systems: Materials Only bundles, Build Your Own with a price for every part, and complete packages with installation.</p>
                        </li>
                    </ul>
                </div>
                <p class="mt-6 mb-6 text-steel-600">Fields marked required must be filled in. Everything else is optional.</p>
                @if ($stale)
                    <p role="status" class="mb-4 rounded-[var(--radius-control)] border border-[#f0d39a] bg-warn-50 px-4 py-3 text-warn-800">The item you selected is no longer available. You can still send us a general inquiry.</p>
                @endif

                <form method="post" action="/contact" novalidate class="space-y-5" data-inquiry-form>
                    @csrf
                    @if ($summary)
                        <div tabindex="-1" role="alert" data-focus-on-load class="rounded-[var(--radius-control)] border-2 border-danger-700 bg-danger-50 p-4 focus:outline-none">
                            <p class="font-bold text-danger-700">{{ $summary }}</p>
                            @if ($e)
                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                                    @foreach (Inquiries::FIELD_TARGET as $k => $target)
                                        @if ($err($k))<li><a href="#{{ $target }}" class="text-danger-700 underline">{{ $err($k) }}</a></li>@endif
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    @endif

                    <input type="hidden" name="token" value="{{ $token }}">
                    {{-- Honeypot: hidden from people and assistive technology --}}
                    <div aria-hidden="true" class="absolute -left-[9999px] h-px w-px overflow-hidden">
                        <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" value=""></label>
                    </div>

                    @if ($v['item_slug'])
                        <div class="rounded-[var(--radius-control)] border border-steel-300 bg-steel-50 p-3" role="group" aria-labelledby="item-label" data-item-chip>
                            <input type="hidden" name="item_type" value="{{ $v['item_type'] }}">
                            <input type="hidden" name="item_slug" value="{{ $v['item_slug'] }}">
                            <input type="hidden" name="item_name" value="{{ $v['item_name'] }}">
                            <p id="item-label" class="text-xs font-semibold tracking-wide text-steel-600 uppercase">Asking about this {{ $v['item_type'] === 'package' ? 'package' : 'product' }}</p>
                            <div class="mt-1 flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold text-steel-950">{{ $v['item_name'] }}</p>
                                <button id="item-remove" type="button" data-remove-item class="inline-flex min-h-11 items-center gap-1 rounded px-2 text-sm font-semibold text-steel-800 underline hover:text-steel-950">
                                    <x-icon name="x" class="size-4" /> Remove<span class="sr-only"> selected item</span>
                                </button>
                            </div>
                        </div>
                    @elseif ($err('item'))
                        <p id="item-remove" tabindex="-1" class="text-sm font-semibold text-danger-700">{{ $err('item') }}</p>
                    @endif

                    <x-form-field id="f-name" label="Your name" :error="$err('name')" required>
                        <input id="f-name" name="name" autocomplete="name" value="{{ $v['name'] }}" maxlength="{{ Inquiries::LIMITS['name'] }}" required
                            @if ($err('name')) aria-invalid="true" aria-describedby="f-name-error" @endif class="{{ $input }}">
                    </x-form-field>

                    <fieldset class="space-y-4">
                        <legend class="text-base font-semibold text-steel-950">How can we reach you?</legend>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-form-field id="f-phone" label="Mobile or phone" :error="$err('phone')" required>
                                <input id="f-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" value="{{ $v['phone'] }}" maxlength="{{ Inquiries::LIMITS['phone'] }}" required
                                    @if ($err('phone')) aria-invalid="true" aria-describedby="f-phone-error" @endif
                                    class="{{ $input }} tabular">
                            </x-form-field>
                            <x-form-field id="f-email" label="Email" :error="$err('email')" required>
                                <input id="f-email" name="email" type="email" autocomplete="email" spellcheck="false" value="{{ $v['email'] }}" maxlength="{{ Inquiries::LIMITS['email'] }}" required
                                    @if ($err('email')) aria-invalid="true" aria-describedby="f-email-error" @endif
                                    class="{{ $input }}">
                            </x-form-field>
                        </div>
                    </fieldset>

                    <x-form-field id="f-type" label="What is your inquiry about?" :error="$err('inquiry_type')" required>
                        <select id="f-type" name="inquiry_type" required data-inquiry-type @if ($err('inquiry_type')) aria-invalid="true" aria-describedby="f-type-error" @endif class="{{ $input }}">
                            <option value="">Choose one…</option>
                            @foreach (Labels::INQUIRY_TYPES as $value => $label)<option value="{{ $value }}" @selected($v['inquiry_type'] === $value)>{{ $label }}</option>@endforeach
                        </select>
                    </x-form-field>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-form-field id="f-location" label="Location" hint="City or province" :error="$err('location')" required>
                            <input id="f-location" name="location" autocomplete="address-level2" value="{{ $v['location'] }}" maxlength="{{ Inquiries::LIMITS['location'] }}" required
                                @if ($err('location')) aria-invalid="true" @endif
                                aria-describedby="{{ $describe('f-location-hint', $err('location') ? 'f-location-error' : null) }}" class="{{ $input }}">
                        </x-form-field>
                        <div data-bill-field data-relevant="{{ implode(',', Labels::BILL_RELEVANT) }}" @unless ($billShown) hidden @endunless>
                            <x-form-field id="f-bill" label="Average monthly electricity bill" hint="Optional — helps us size a system" :error="$err('bill_range')">
                                <select id="f-bill" name="bill_range" @if ($err('bill_range')) aria-invalid="true" @endif aria-describedby="{{ $describe('f-bill-hint', $err('bill_range') ? 'f-bill-error' : null) }}" class="{{ $input }}">
                                    @foreach (Labels::BILL_RANGES as $value => $label)<option value="{{ $value }}" @selected($v['bill_range'] === $value)>{{ $label }}</option>@endforeach
                                </select>
                            </x-form-field>
                        </div>
                    </div>

                    <x-form-field id="f-message" label="Message" hint="Your property, system or equipment needs, and any timing." :error="$err('message')" required>
                        <textarea id="f-message" name="message" rows="5" maxlength="{{ Inquiries::LIMITS['message'] }}" required data-count="f-message-count"
                            @if ($err('message')) aria-invalid="true" @endif aria-describedby="{{ $describe('f-message-hint', $err('message') ? 'f-message-error' : null, 'f-message-count') }}"
                            class="{{ $input }} py-3">{{ $v['message'] }}</textarea>
                        <p id="f-message-count" class="mt-1 text-right text-xs text-steel-600 tabular">{{ mb_strlen($v['message']) }} / {{ Inquiries::LIMITS['message'] }}</p>
                    </x-form-field>

                    <p class="text-sm text-steel-600">We use your details only to reply to this inquiry. See our <a href="/privacy" class="font-semibold text-steel-900 underline">privacy notice</a>.</p>

                    <button type="submit" data-pending-label="Sending…" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-[var(--radius-control)] bg-gold-500 px-6 text-base font-semibold text-steel-950 hover:bg-gold-400 disabled:cursor-wait disabled:opacity-70 sm:w-auto">Send inquiry</button>
                </form>
            @endif
        </section>

        <aside aria-labelledby="direct-title" class="space-y-8">
            <div>
                <h2 id="direct-title" class="text-2xl font-bold text-steel-950">Contact us directly</h2>
                <p class="mt-1 mb-5 text-steel-600">Prefer to talk? Call or message us.</p>
                <x-contact-routes :settings="$settings" />
            </div>
            <div>
                <h2 class="mb-4 text-xl font-bold text-steel-950">Office and warehouse</h2>
                <x-addresses :settings="$settings" />
                @php $maps = \App\Support\Shop::directionLinks(); @endphp
                <div class="mt-4 overflow-hidden rounded-[var(--radius-panel)] border border-steel-200 bg-steel-100" style="aspect-ratio: 4 / 3">
                    <iframe src="https://www.google.com/maps?q={{ rawurlencode(\App\Support\Shop::MAPS_NAME.', Dasmariñas, Cavite') }}&amp;output=embed" title="Map: {{ \App\Support\Shop::MAPS_NAME }}, Dasmariñas, Cavite" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="width: 100%; height: 100%; border: 0"></iframe>
                </div>
                <p class="mt-2 text-sm text-steel-600">Directions: <a href="{{ $maps['google'] }}" target="_blank" rel="noopener" class="font-semibold text-steel-900 underline">Google Maps</a> or <a href="{{ $maps['waze'] }}" target="_blank" rel="noopener" class="font-semibold text-steel-900 underline">Waze</a> <span class="sr-only">(open in a new tab)</span></p>
                <p class="mt-6 text-sm text-steel-700">Have a quick question? See our <a href="/faq" class="font-semibold text-steel-900 underline">frequently asked questions</a>.</p>
            </div>
        </aside>
    </x-container>
    @include('partials.page-motion')
</x-site-layout>
