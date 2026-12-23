@php
    use App\Support\Contact;
    use App\Support\PublicContent;
    use App\Support\Site;
    $settings = PublicContent::settings();
    $menuContacts = collect(Contact::channels($settings))->whereIn('key', ['phone', 'whatsapp', 'viber']);
    $cartCount = \App\Support\Shop::visible() ? \App\Support\Shop::count() : null;
    $member = \App\Support\Members::current();
    $productCategories = PublicContent::snapshot()['categories'];
    $currentCategory = request()->is('products') ? (string) request()->query('category', '') : '';
    $isActive = fn (string $href) => request()->is(ltrim($href, '/')) || request()->is(ltrim($href, '/').'/*') || ($href === '/about' && request()->is('contact', 'blog', 'blog/*', 'payment-methods', 'delivery-rates'));
    $currentPackageType = request()->is('packages') ? (string) request()->query('type', '') : '';
    // Drop-down sub-menus under a main menu item: [aria label, "all" link or null, items].
    $subMenus = [];
    if ($productCategories->isNotEmpty()) {
        $subMenus['/products'] = ['Product categories', ['/products', 'All Products', request()->is('products') && $currentCategory === ''],
            [...$productCategories->map(fn ($c) => ['/products?category='.$c->slug.'#categories', $c->name, $currentCategory === $c->slug])->all(),
                ['/account/quotation', \App\Support\Quotations::NAME, request()->is('account/quotation', 'account/quotation/*')]]];
    }
    $subMenus['/services'] = ['Our services', ['/services', 'All Services', request()->is('services')], [
        ['/services/installation', 'Installation', request()->is('services/installation')],
        ['/services/supply', 'Supply', request()->is('services/supply')],
        ['/services/consultation', 'Consultation', request()->is('services/consultation')],
        ['/services/training-seminars', 'Training & Seminars', request()->is('services/training-seminars', 'services/training-seminars/*')],
        ['/services/sld-block-diagram', 'SLD & Block Diagram', request()->is('services/sld-block-diagram')],
        ['/courses/solar-pv-system-design', 'Online Course', request()->is('courses/*')],
    ]];
    $subMenus['/about'] = ['About JFL Solar', null, array_map(fn ($i) => [$i['href'], $i['label'], request()->is(ltrim($i['href'], '/'), ltrim($i['href'], '/').'/*')], Site::ABOUT_MENU)];
    $subMenus['/packages'] = ['Package types', ['/packages', 'All Packages', request()->is('packages') && $currentPackageType === ''], [
        ['/packages?type=materials', 'Materials Only', $currentPackageType === 'materials', [
            ['/packages?type=duo', 'Duo Package', $currentPackageType === 'duo'],
            ['/packages?type=trio', 'Trio Package', $currentPackageType === 'trio'],
            ['/packages?type=diy', 'DIY Kit', $currentPackageType === 'diy'],
        ]],
        ['/packages/build-your-own', 'Build Your Own', request()->is('packages/build-your-own')],
        ['/packages?type=complete', 'Complete Packages', $currentPackageType === 'complete', [
            ['/packages?type=introductory', 'Introductory Package', $currentPackageType === 'introductory'],
            ['/packages?type=full', 'Full Package', $currentPackageType === 'full'],
        ]],
    ]];
    $subMenus['/faq'] = ['FAQ and guides', ['/faq', 'Frequently Asked Questions', request()->is('faq')], [
        ['/technical-support', 'Technical support', request()->is('technical-support')],
        ['/net-metering', 'Net metering guide', request()->is('net-metering', 'net-metering/*')],
        ['/hybrid-pv-system-guide', 'How hybrid PV systems work', request()->is('hybrid-pv-system-guide', 'hybrid-pv-system-guide/*')],
        ['/grid-tied-pv-system-guide', 'How grid-tied PV systems work', request()->is('grid-tied-pv-system-guide', 'grid-tied-pv-system-guide/*')],
        ['/off-grid-pv-system-guide', 'How off-grid PV systems work', request()->is('off-grid-pv-system-guide')],
    ]];
    // Sub-menu under "Account" for signed-in members: shortcuts to the sections of the account page.
    $accountMenu = $member ? array_values(array_filter([
        $cartCount !== null ? ['/account/cart', 'Your Cart'] : null,
        ['/account/quotation', 'Your Quotations'],
        ['/account/price-list', 'Price List'],
        ['/account/course', 'Online Course'],
        ['/account/diy-tutorial', 'Tutorials'],
        ['/account/orders', 'Your Orders'],
        ['/account/downloads', 'Downloads'],
        ['/forum', 'Forum'],
        // Staff only (signed in to the admin as well): the staff-only Installation fees page.
        auth('web')->check() ? ['/installation-fees', 'Installation Fees (staff)'] : null,
    ])) : [];
@endphp
<header class="sticky top-0 z-40 border-b border-steel-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/90">
    <div class="mx-auto flex h-[4.5rem] max-w-[76rem] items-center gap-2 px-3 sm:gap-3 sm:px-6 lg:h-20 lg:px-8">
        <x-logo priority class="site-logo" />
        <div class="hdr-actions ml-auto flex items-center gap-1 lg:gap-4">
            <nav aria-label="Main" class="site-nav hidden lg:block">
                <style>
                    .nav-dd-menu { position: absolute; left: 0; top: 100%; z-index: 50; min-width: 15rem; padding-top: .35rem; display: none; }
                    .nav-dd:hover .nav-dd-menu, .nav-dd:focus-within .nav-dd-menu { display: block; }
                    .nav-dd-link { display: block; padding: .55rem .75rem; border-radius: var(--radius-control); color: var(--color-steel-800); white-space: nowrap; font-size: .95rem; }
                    .nav-dd-link:hover, .nav-dd-link:focus-visible { background: var(--color-steel-50); color: var(--color-steel-950); }
                    .nav-dd-kids { margin: 0 0 .15rem .75rem; padding-left: .4rem; border-left: 2px solid var(--color-gold-400); }
                    .nav-dd-kids .nav-dd-link { padding-block: .4rem; font-size: .9rem; }
                    .nav-dd-link[aria-current=page] { background: var(--color-gold-50); color: var(--color-steel-950); font-weight: 600; }
                    @media (max-width: 1279.98px) { .site-nav a { padding-inline: .45rem; font-size: .9rem; } .site-nav a > span { left: .45rem; right: .45rem; } }
                    @media (min-width: 1024px) and (max-width: 1359.98px) { .site-nav a { padding-inline: .3rem; font-size: .86rem; } .site-nav a > span { left: .3rem; right: .3rem; } .hdr-actions { gap: .2rem !important; } }
                    @media (min-width: 1024px) and (max-width: 1199.98px) { .site-nav a { padding-inline: .2rem; font-size: .82rem; } .site-nav a > span { left: .2rem; right: .2rem; } .hdr-quote { padding-inline: .6rem !important; font-size: .84rem !important; } }
                    @media (max-width: 639.98px) { .auth-label { display: none; } header [data-auth-open], header a[href="/account"] { padding-inline: 0 !important; } .hdr-actions { gap: 0 !important; } }
                    @media (max-width: 399.98px) { header .site-logo img { width: 104px !important; } .hdr-quote { white-space: normal !important; max-width: 5.6rem; padding-inline: .55rem !important; text-align: center; font-size: .8rem !important; line-height: 1.1; } }</style>
                <ul class="flex items-center gap-1">
                    @foreach (Site::NAV as $item)
                        @php $active = $isActive($item['href']); $sub = $subMenus[$item['href']] ?? null; $dropdown = (bool) $sub; @endphp
                        <li @if ($dropdown) class="nav-dd relative" @endif>
                            @php $navTag = $item['href'] === '/services' ? 'button' : 'a'; @endphp
                            <{{ $navTag }} @if ($navTag === 'a') href="{{ $item['href'] }}" @else type="button" style="cursor: default" @endif @if ($active) aria-current="page" @endif
                                class="relative inline-flex min-h-11 items-center px-3 text-[0.95rem] font-semibold whitespace-nowrap transition-colors {{ $active ? 'text-steel-950' : 'text-steel-700 hover:text-steel-950' }}">
                                {{ $item['label'] }}
                                @if ($dropdown)<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: .85rem; height: .85rem; margin-left: .2rem"><path d="M6 9l6 6 6-6"/></svg>@endif
                                @if ($active)<span aria-hidden="true" class="absolute inset-x-3 bottom-1 h-[3px] rounded bg-gold-500"></span>@endif
                            </{{ $navTag }}>
                            @if ($dropdown)
                                <div class="nav-dd-menu">
                                    <ul aria-label="{{ $sub[0] }}" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-2 shadow-2xl">
                                        @if ($sub[1])<li><a href="{{ $sub[1][0] }}" @if ($sub[1][2] ?? false) aria-current="page" @endif class="nav-dd-link font-semibold">{{ $sub[1][1] }}</a></li>@endif
                                        @foreach ($sub[2] as $subItem)
                                            @php [$subHref, $subLabel, $subCurrent] = $subItem; $kids = $subItem[3] ?? []; @endphp
                                            <li><a href="{{ $subHref }}" @if ($subCurrent) aria-current="page" @endif class="nav-dd-link">{{ $subLabel }}</a>
                                                @if ($kids)
                                                    <ul aria-label="{{ $subLabel }}" class="nav-dd-kids">
                                                        @foreach ($kids as [$kidHref, $kidLabel, $kidCurrent])
                                                            <li><a href="{{ $kidHref }}" @if ($kidCurrent) aria-current="page" @endif class="nav-dd-link">{{ $kidLabel }}</a></li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
            @if ($member)
                <style>
                    .acct-dd .nav-dd-menu { left: auto; right: 0; min-width: 13rem; }
                    @media (max-width: 1023.98px) { .acct-dd:hover .nav-dd-menu, .acct-dd:focus-within .nav-dd-menu { display: none; } }
                </style>
                <div class="nav-dd acct-dd relative">
                <a href="/account" aria-label="Your account" @if (request()->is('account')) aria-current="page" @endif
                    style="min-width: 2.75rem" class="inline-flex min-h-11 items-center justify-center gap-1 rounded-[var(--radius-control)] px-2 text-sm font-semibold whitespace-nowrap text-steel-700 hover:bg-steel-100 hover:text-steel-950 aria-[current=page]:bg-gold-50">
                    @if ($photo = \App\Support\Members::photoUrl($member))
                        <img src="{{ $photo }}" alt="" width="24" height="24" class="size-6 rounded-full object-cover">
                    @else
                        <x-icon name="user" class="size-4" />
                    @endif
                    <span class="auth-label">Account</span>
                    <svg aria-hidden="true" class="hidden lg:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: .85rem; height: .85rem"><path d="M6 9l6 6 6-6"/></svg>
                </a>
                <div class="nav-dd-menu">
                    <ul aria-label="Your account" class="rounded-[var(--radius-panel)] border border-steel-200 bg-white p-2 shadow-2xl">
                        <li><a href="/account" @if (request()->is('account')) aria-current="page" @endif class="nav-dd-link font-semibold">Your Account</a></li>
                        @foreach ($accountMenu as [$accHref, $accLabel])
                            <li><a href="{{ $accHref }}" @if (request()->is(ltrim(strtok($accHref, '#'), '/'))) aria-current="page" @endif class="nav-dd-link">{{ $accLabel }}</a></li>
                        @endforeach
                        <li class="mt-1 border-t border-steel-200 pt-1"><form method="post" action="/logout">@csrf<button type="submit" class="nav-dd-link w-full text-left" style="cursor:pointer">Log out</button></form></li>
                    </ul>
                </div>
                </div>
            @else
                <a href="/login" data-auth-open="login" aria-haspopup="dialog" aria-label="Log in or create an account" @if (request()->is('login', 'signup')) aria-current="page" @endif
                    style="min-width: 2.75rem" class="inline-flex min-h-11 items-center justify-center gap-1 rounded-[var(--radius-control)] px-2 text-sm font-semibold whitespace-nowrap text-steel-700 hover:bg-steel-100 hover:text-steel-950 aria-[current=page]:bg-gold-50">
                    <x-icon name="user" class="size-4" />
                    <span class="auth-label">Log in</span>
                </a>
            @endif
            @if ($cartCount !== null)
                <a href="/account/cart" @if (request()->is('account/cart', 'checkout')) aria-current="page" @endif
                    class="relative inline-flex size-11 items-center justify-center rounded-[var(--radius-control)] text-steel-900 hover:bg-steel-100 aria-[current=page]:bg-gold-50">
                    <x-icon name="cart" class="size-6" />
                    <span class="sr-only">Cart{{ $cartCount ? ', '.$cartCount.' '.($cartCount === 1 ? 'item' : 'items') : ', empty' }}</span>
                    @if ($cartCount)<span aria-hidden="true" class="absolute top-0 rounded-full bg-steel-900 px-1 text-center text-xs leading-5 font-bold text-white tabular" style="right: 0; min-width: 1.25rem; transform: translate(20%, -20%)">{{ $cartCount }}</span>@endif
                    @if (session('pkg_added') || session('cart_added'))
                        {{-- Just added something: the basket glows gold for a few seconds with a small "Added" tag under it. --}}
                        <span class="cart-added-tag" aria-hidden="true">Added</span>
                    @endif
                </a>
                @if (session('pkg_added') || session('cart_added'))
                    <style>
                        @keyframes cartGlow { 0%, 100% { box-shadow: 0 0 0 0 rgba(255, 176, 4, 0); background: transparent; } 15%, 60% { box-shadow: 0 0 0 4px rgba(255, 176, 4, .35), 0 0 18px 6px rgba(255, 176, 4, .55); background: #fff4d6; } }
                        @keyframes cartTag { 0% { opacity: 0; transform: translate(-50%, -4px); } 12%, 80% { opacity: 1; transform: translate(-50%, 0); } 100% { opacity: 0; transform: translate(-50%, 0); } }
                        a[href="/account/cart"].relative { animation: cartGlow 1.4s ease-in-out 6; }
                        .cart-added-tag { position: absolute; left: 50%; top: 100%; margin-top: 2px; white-space: nowrap; border-radius: 9999px; background: #ffb004; color: #1f2a3c; font-size: 11px; font-weight: 700; line-height: 1; padding: 3px 7px; pointer-events: none; animation: cartTag 8.5s ease forwards; }
                        @media (prefers-reduced-motion: reduce) { a[href="/account/cart"].relative { animation: none; box-shadow: 0 0 0 3px rgba(255, 176, 4, .6); } .cart-added-tag { animation: none; transform: translateX(-50%); } }
                    </style>
                @endif
            @endif
            {{-- Gold button: "Make a Quotation" everywhere except the Products page and the Make a Quotation pages themselves, where it is "Inquire" (the inquiry form). --}}
            @php
                $quoteBtn = request()->is('products', 'account/quotation', 'account/quotation/*')
                    ? ['href' => Site::QUOTE_HREF, 'label' => 'Inquire']
                    : ['href' => '/account/quotation', 'label' => \App\Support\Quotations::NAME];
            @endphp
            <a href="{{ $quoteBtn['href'] }}" class="hdr-quote inline-flex min-h-11 items-center rounded-[var(--radius-control)] bg-gold-500 px-3 text-sm font-semibold whitespace-nowrap text-steel-950 hover:bg-gold-400 sm:px-4 sm:text-[0.95rem]">
                {{ $quoteBtn['label'] }}
            </a>

            {{-- Mobile menu: native <dialog>.showModal() — focus moves in, page behind is inert, Escape closes, focus returns. --}}
            <button type="button" data-open-dialog="mobile-menu" aria-haspopup="dialog" aria-controls="mobile-menu"
                class="inline-flex size-11 items-center justify-center rounded-[var(--radius-control)] text-steel-900 hover:bg-steel-100 lg:hidden">
                <x-icon name="menu" class="size-6" />
                <span class="sr-only">Open menu</span>
            </button>
            <dialog id="mobile-menu" aria-label="Menu" data-backdrop-close class="sheet bg-white text-steel-900 shadow-2xl">
                <div class="flex h-full flex-col overflow-y-auto overscroll-contain">
                    <div class="flex items-center justify-between border-b border-steel-200 px-4 py-3">
                        <span class="font-display text-lg font-bold">Menu</span>
                        <button type="button" data-close-dialog autofocus class="inline-flex size-11 items-center justify-center rounded-[var(--radius-control)] hover:bg-steel-100">
                            <x-icon name="x" class="size-6" />
                            <span class="sr-only">Close menu</span>
                        </button>
                    </div>
                    <nav aria-label="Main" class="px-2 py-3">
                        <ul>
                            @foreach (Site::NAV as $item)
                                <li>
                                    @if ($item['href'] === '/services')
                                        <span class="flex min-h-12 items-center px-3 text-lg font-semibold text-steel-950">{{ $item['label'] }}</span>
                                    @else
                                    <a href="{{ $item['href'] }}" data-close-dialog @if ($isActive($item['href'])) aria-current="page" @endif
                                        class="flex min-h-12 items-center justify-between rounded-[var(--radius-control)] px-3 text-lg font-semibold hover:bg-steel-50 aria-[current=page]:bg-gold-50 aria-[current=page]:text-steel-950">
                                        {{ $item['label'] }}
                                        <x-icon name="arrow" class="size-4 text-steel-400" />
                                    </a>
                                    @endif
                                    @if ($sub = $subMenus[$item['href']] ?? null)
                                        <ul aria-label="{{ $sub[0] }}" class="mb-1 border-l border-steel-200" style="margin-left: .75rem; padding-left: .5rem">
                                            @if ($sub[1])
                                                <li><a href="{{ $sub[1][0] }}" data-close-dialog @if ($sub[1][2] ?? false) aria-current="page" @endif
                                                    class="flex min-h-11 items-center rounded-[var(--radius-control)] px-3 font-semibold text-steel-800 hover:bg-steel-50 aria-[current=page]:bg-gold-50">{{ $sub[1][1] }}</a></li>
                                            @endif
                                            @foreach ($sub[2] as $subItem)
                                                @php [$subHref, $subLabel, $subCurrent] = $subItem; $kids = $subItem[3] ?? []; @endphp
                                                <li><a href="{{ $subHref }}" data-close-dialog @if ($subCurrent) aria-current="page" @endif
                                                    class="flex min-h-11 items-center rounded-[var(--radius-control)] px-3 text-steel-800 hover:bg-steel-50 aria-[current=page]:bg-gold-50">{{ $subLabel }}</a>
                                                    @if ($kids)
                                                        <ul aria-label="{{ $subLabel }}" style="margin-left: .75rem; padding-left: .5rem; border-left: 2px solid #ffb004">
                                                            @foreach ($kids as [$kidHref, $kidLabel, $kidCurrent])
                                                                <li><a href="{{ $kidHref }}" data-close-dialog @if ($kidCurrent) aria-current="page" @endif
                                                                    class="flex min-h-11 items-center rounded-[var(--radius-control)] px-3 text-steel-700 hover:bg-steel-50 aria-[current=page]:bg-gold-50">{{ $kidLabel }}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                    <div class="mt-auto space-y-3 border-t border-steel-200 p-4">
                        <a href="{{ $member ? '/account' : '/login' }}" @unless ($member) data-auth-open="login" @endunless data-close-dialog class="flex min-h-12 items-center justify-center gap-2 rounded-[var(--radius-control)] border border-steel-300 font-semibold text-steel-950 hover:bg-steel-50"><x-icon name="user" class="size-5" /> {{ $member ? 'Your account' : 'Log in / Create account' }}</a>
                        @if ($accountMenu)
                            <ul aria-label="Your account" class="grid grid-cols-2 gap-2">
                                @foreach ($accountMenu as [$accHref, $accLabel])
                                    <li><a href="{{ $accHref }}" data-close-dialog class="flex min-h-11 items-center justify-center rounded-[var(--radius-control)] bg-steel-50 px-2 text-center text-sm font-semibold text-steel-800 hover:bg-steel-100">{{ $accLabel }}</a></li>
                                @endforeach
                                <li><form method="post" action="/logout">@csrf<button type="submit" class="flex min-h-11 w-full items-center justify-center rounded-[var(--radius-control)] bg-steel-50 px-2 text-center text-sm font-semibold text-steel-800 hover:bg-steel-100">Log out</button></form></li>
                            </ul>
                        @endif
                        <a href="{{ $quoteBtn['href'] }}" data-close-dialog class="flex min-h-12 items-center justify-center rounded-[var(--radius-control)] bg-gold-500 font-semibold text-steel-950 hover:bg-gold-400">{{ $quoteBtn['label'] }}</a>
                        <ul class="space-y-1">
                            @foreach ($menuContacts as $c)
                                <li>
                                    <a href="{{ $c['href'] }}" class="flex min-h-11 items-center gap-3 rounded-[var(--radius-control)] px-2 hover:bg-steel-50">
                                        <x-icon :name="$c['key'] === 'phone' ? 'phone' : 'chat'" class="size-5 text-gold-800" />
                                        <span>
                                            <span class="block text-sm text-steel-600">{{ $c['label'] }}</span>
                                            <span class="block font-semibold tabular">{{ $c['detail'] }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </dialog>
        </div>
    </div>
</header>
{{-- A signed-in member with an unread personal message from JFL Solar sees this on every page until they read and close it. --}}
@if ($member && ! request()->is('account') && ($unreadMessages = \App\Support\MemberMessages::open($member->id)->count()))
    <div role="status" class="border-b border-[#bfdbfe] bg-[#eff6ff]">
        <x-container class="flex flex-wrap items-center justify-between gap-2 py-2.5 text-steel-900">
            <p class="font-semibold">✉️ You have {{ $unreadMessages === 1 ? 'a message' : $unreadMessages.' messages' }} from JFL Solar.</p>
            <a href="/account" class="font-semibold underline underline-offset-2">Read {{ $unreadMessages === 1 ? 'it' : 'them' }} on your account page</a>
        </x-container>
    </div>
@endif
@unless ($member)
    @include('partials.auth-dialog')
@endunless
