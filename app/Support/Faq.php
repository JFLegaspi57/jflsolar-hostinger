<?php

namespace App\Support;

use App\Models\SiteSetting;

/** Frequently asked questions (wording editable in Admin → Page text → FAQ). */
final class Faq
{
    public const COUNT = 28;

    /** Question number => page linked under the answer. */
    public const LINKS = [
        2 => ['/services#system-types', 'Compare system types'],
        3 => ['/pv-calculator', 'Open the PV Calculator'],
        4 => ['/packages?type=materials', 'See Materials Only bundles'],
        5 => ['/account/quotation', 'Open Make a Quotation'],
        6 => ['/contact#quote', 'Send an inquiry'],
        8 => ['/products', 'Browse products'],
        9 => ['/delivery-rates', 'See delivery rates'],
        11 => ['/signup', 'Sign up free'],
        12 => ['/forum', 'Visit the forum'],
        13 => ['/hybrid-pv-system-guide', 'Start with the hybrid PV system guide'],
        14 => ['/projects', 'See our projects'],
        16 => ['/services', 'How our support works'],
        17 => ['/net-metering', 'Read our net metering guide'],
        26 => ['/signup', 'Sign up free'],
    ];

    /** @return list<array{q: string, a: string, link: ?array{0: string, 1: string}}> */
    public static function items(SiteSetting $settings): array
    {
        $tokens = [
            '{order}' => Shop::visible() ? Shop::howToBuy($settings) : 'Our online shop is closed for now; send us a quote request or call us to order.',
            '{phone}' => $settings->phone_display,
        ];
        $out = [];
        for ($i = 1; $i <= self::COUNT; $i++) {
            $out[] = [
                'q' => PageText::get("faq.q{$i}.q"),
                'a' => trim(strtr(PageText::get("faq.q{$i}.a"), $tokens)),
                'link' => self::LINKS[$i] ?? null,
            ];
        }
        foreach (FaqExtra::all() as $x) {
            $out[] = ['q' => $x['q'], 'a' => $x['a'], 'link' => null];
        }

        return $out;
    }

    /** FAQPage structured data for search engines. */
    public static function jsonLd(array $items): string
    {
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($it) => [
                '@type' => 'Question',
                'name' => $it['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $it['a']],
            ], $items),
        ];

        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
    }
}
