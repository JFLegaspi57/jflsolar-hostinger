<?php

namespace App\Support;

/** Fixed brand facts and navigation. Editable contact details live in site_settings. */
final class Site
{
    /** Show the "We're hiring" link line on the home page and the account page. */
    public const JOB_OPENING_STRIP = true;

    public const NAME = 'JFL Solar';
    public const TAGLINE = 'PV System Solutions';
    /** Full company name: home page title and link previews. */
    public const COMPANY = 'JFL Solar & Renewables Corp.';
    public const AUDIENCES = 'For residential, industrial and commercial';
    public const DESCRIPTION = 'Solar PV installation, consultancy and equipment distribution for homes and businesses across the Philippines.';

    public const NAV = [
        ['href' => '/services', 'label' => 'Services'],
        ['href' => '/pv-calculator', 'label' => 'PV Calculator'],
        ['href' => '/packages', 'label' => 'Packages'],
        ['href' => '/products', 'label' => 'Products'],
        ['href' => '/projects', 'label' => 'Projects'],
        ['href' => '/faq', 'label' => 'FAQ'],
        ['href' => '/about', 'label' => 'About Us'],
    ];

    /** Drop-down under "About" in the main menu (Contact lives here, not as a separate menu item). */
    public const ABOUT_MENU = [
        ['href' => '/about', 'label' => 'Who We Are'],
        ['href' => '/about/our-logo', 'label' => 'Our Logo'],
        ['href' => '/contact', 'label' => 'Contact Us'],
        ['href' => '/brands', 'label' => 'Our Brands'],
        ['href' => '/payment-methods', 'label' => 'Payment Methods'],
        ['href' => '/delivery-rates', 'label' => 'Delivery Rates'],
        ['href' => '/blog', 'label' => 'Blog Posts'],
        ['href' => '/job-opening', 'label' => 'Job Opening'],
    ];

    /** Pages listed in the footer only (not in the main menu). The forum stays open at /forum. */
    public const HELP_LINKS = [
        ['href' => '/faq', 'label' => 'FAQ'],
        ['href' => '/delivery-rates', 'label' => 'Delivery rates'],
        ['href' => '/forum', 'label' => 'Forum'],
        ['href' => '/technical-support', 'label' => 'Technical support'],
        ['href' => '/net-metering', 'label' => 'Net metering guide'],
        ['href' => '/hybrid-pv-system-guide', 'label' => 'How hybrid PV systems work'],
        ['href' => '/grid-tied-pv-system-guide', 'label' => 'How grid-tied PV systems work'],
        ['href' => '/off-grid-pv-system-guide', 'label' => 'How off-grid PV systems work'],
    ];

    public const QUOTE_HREF = '/contact#quote';

    /** JF Legaspi's YouTube channel, listed on the contact page. */
    public const YOUTUBE_URL = 'https://www.youtube.com/@JFLegaspi';

    /** Sales mailbox (alias of the main mailbox), shown after the public email in contact lists. */
    public const SALES_EMAIL = 'sales@jflsolar.ph';

    /**
     * Search engines may index the public pages: live mode, and either indexing is on or the
     * visitor is on jflsolar.ph itself. SEARCH_INDEXING=false keeps temporary addresses
     * (e.g. Hostinger's *.hostingersite.com) out of search results; the real domain is indexed.
     */
    public static function allowsIndexing(): bool
    {
        return self::isProduction() && (config('site.indexing') || self::onOwnHost());
    }

    /** Google Analytics or the Meta Pixel is set up and this is the live site. */
    public static function tracking(): bool
    {
        return self::isProduction() && (config('site.ga4_id') !== '' || config('site.meta_pixel_id') !== '');
    }

    public static function isProduction(): bool
    {
        return config('site.env') === 'production';
    }

    /** The business's own web addresses, and the main one used in links, sitemaps and canonical tags. */
    public const OWN_HOSTS = ['jflsolar.ph', 'www.jflsolar.ph'];

    public const CANONICAL_URL = 'https://jflsolar.ph';

    /** The visitor is on jflsolar.ph (only these exact hosts count, so a forged Host header cannot). */
    public static function onOwnHost(): bool
    {
        return in_array(strtolower((string) request()->getHost()), self::OWN_HOSTS, true);
    }

    /**
     * Absolute site address: https://jflsolar.ph when the visitor is on jflsolar.ph (even if
     * APP_URL still holds a temporary address); otherwise APP_URL.
     */
    public static function url(string $path = ''): string
    {
        return (self::onOwnHost() ? self::CANONICAL_URL : config('site.url')).$path;
    }

    /** Same as url(); kept for links that leave the page (emails, printouts). */
    public static function publicUrl(string $path = ''): string
    {
        return self::url($path);
    }

    public static function telHref(string $e164): string
    {
        return 'tel:'.$e164;
    }

    public static function whatsappHref(string $e164): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', $e164);
    }

    /** Viber deep link; opens the Viber app if installed. */
    public static function viberHref(string $e164): string
    {
        return 'viber://chat?number='.rawurlencode($e164);
    }
}
