<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagePosterCardTest extends TestCase
{
    use RefreshDatabase;

    private function package(string $slug): Package
    {
        return Package::query()->create([
            'slug' => $slug, 'name' => 'Poster '.$slug, 'description' => '', 'summary' => 'Complete package', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'components' => [], 'status' => 'published', 'is_sample' => false,
            'inverter_kw' => 10, 'array_kwp' => 13, 'battery_kwh' => 16, 'pricing_mode' => 'starting', 'price_php' => 573000,
        ]);
    }

    private function image(Package $p, string $key, int $w, int $h, bool $cover): void
    {
        MediaAsset::query()->create(['kind' => 'image', 'storage_key' => 'packages/'.$p->id.'/'.$key, 'package_id' => $p->id,
            'alt' => 'Image', 'widths' => [640], 'width' => $w, 'height' => $h, 'is_cover' => $cover, 'sort_order' => $cover ? 10 : 20]);
    }

    public function test_a_portrait_image_turns_a_complete_package_card_into_a_poster(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        $a = $this->package('t-poster-a');
        $this->image($a, '00000000-0000-4000-8000-0000000000a1', 1280, 720, true);
        $this->image($a, '00000000-0000-4000-8000-0000000000a2', 1200, 1600, false);
        $b = $this->package('t-poster-b');
        $this->image($b, '00000000-0000-4000-8000-0000000000b1', 1200, 1600, false);
        PublicContent::flush();

        $html = $this->get('/packages?type=complete')->assertOk()->getContent();
        $this->assertSame(2, substr_count($html, 'data-poster-card'));
        $this->assertStringContainsString('0000000000a2/640.webp', $html);
        $this->assertStringNotContainsString('0000000000a1/640.webp', $html);
        $this->assertStringContainsString('From ₱573,000, inverter 10 kW, solar array 13 kWp, battery 16 kWh. View package.', $html);
        // Poster cards have no Compare checkboxes, so the compare bar is hidden.
        $this->assertStringNotContainsString('data-compare-bar', $html);

        // The package page shows the poster as its banner; the gallery keeps the landscape photo only.
        $page = $this->get('/packages/t-poster-a')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#data-poster-banner>\s*<img src="[^"]+0000000000a2/#', $page);
        $gallery = substr($page, strpos($page, 'aria-label="Package images"'));
        $this->assertStringContainsString('0000000000a1/', $gallery);
        $this->assertStringNotContainsString('0000000000a2/', $gallery);

        // A package without a poster has no banner.
        $this->get('/packages/t-poster-b')->assertOk();
        $c = $this->package('t-plain');
        $this->image($c, '00000000-0000-4000-8000-0000000000c1', 1280, 720, true);
        PublicContent::flush();
        $this->get('/packages/t-plain')->assertOk()->assertDontSee('data-poster-banner', false);
    }

    public function test_landscape_only_package_keeps_the_normal_card(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        foreach (['t-land-a', 't-land-b'] as $i => $slug) {
            $p = $this->package($slug);
            $this->image($p, '00000000-0000-4000-8000-00000000000'.$i, 1280, 720, true);
        }
        PublicContent::flush();

        $html = $this->get('/packages?type=complete')->assertOk()->getContent();
        $this->assertStringNotContainsString('data-poster-card', $html);
        $this->assertStringContainsString('data-compare-bar', $html);
    }

    public function test_a_wide_image_is_the_page_banner_with_the_poster_on_phones(): void
    {
        $this->seed();
        $p = $this->package('t-wide');
        $this->image($p, '00000000-0000-4000-8000-0000000000d1', 1280, 720, true);
        $this->image($p, '00000000-0000-4000-8000-0000000000d2', 1200, 1600, false);
        $this->image($p, '00000000-0000-4000-8000-0000000000d3', 1920, 640, false);
        PublicContent::flush();

        $page = $this->get('/packages/t-wide')->assertOk()->getContent();
        $this->assertStringContainsString('data-wide-banner', $page);
        $this->assertStringNotContainsString('data-poster-banner', $page);
        $this->assertMatchesRegularExpression('#<source media="\(min-width: 640px\)" srcset="[^"]+0000000000d3/#', $page);
        $this->assertMatchesRegularExpression('#<img src="[^"]+0000000000d2/#', $page);
        // The product photo, poster and banner are all at the top, so there is no gallery below.
        $this->assertStringNotContainsString('aria-label="Package images"', $page);

        // The card still uses the poster.
        $this->assertStringContainsString('0000000000d2/', $this->get('/packages?type=complete')->getContent());
    }

    public function test_duo_and_trio_combos_get_the_poster_card_and_boxed_side_column(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        $p = $this->package('t-duo');
        $p->update(['package_type' => 'equipment_bundle', 'description' => 'About the duo.', 'inclusions' => ['GoodWe 6kW hybrid inverter'], 'exclusions' => ['Solar panels'],
            'installation_terms' => 'Installation quoted on request.']);
        $this->image($p, '00000000-0000-4000-8000-0000000000d1', 1200, 1600, false);
        $this->image($p, '00000000-0000-4000-8000-0000000000d2', 1920, 640, false);
        PublicContent::flush();

        $this->assertStringContainsString('data-poster-card', $this->get('/packages?type=materials')->assertOk()->getContent());
        $page = $this->get('/packages/t-duo')->assertOk()->getContent();
        $this->assertStringContainsString('data-wide-banner', $page);
        $this->assertStringContainsString('the package equipment', $page);
        $aside = substr($page, strpos($page, '<aside'), strpos($page, '</aside>') - strpos($page, '<aside'));
        foreach (['data-about-package', 'data-incl-box', 'data-excl-box', 'data-install-box', 'Installation quoted on request.'] as $needle) {
            $this->assertStringContainsString($needle, $aside);
        }
    }
}
