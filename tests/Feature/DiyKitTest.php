<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiyKitTest extends TestCase
{
    use RefreshDatabase;

    private function makeKit(string $status = 'published'): void
    {
        Package::query()->create(['slug' => '6kw-hybrid-solar-pv-diy-kit', 'name' => '6kW Hybrid Solar PV DIY Kit', 'description' => '',
            'summary' => 'x', 'package_type' => 'equipment_bundle', 'inclusions' => [], 'exclusions' => [], 'components' => [],
            'status' => $status, 'is_sample' => false, 'pricing_mode' => 'fixed', 'price_php' => 278425, 'price_is_sample' => false,
            'price_basis' => 'Pickup price, supply only, VAT exclusive']);
        PublicContent::flush();
    }

    public function test_home_shows_diyers_favorite_right_after_start_from_a_package(): void
    {
        $this->seed();
        $this->makeKit();
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertStringContainsString("DIYer's Favorite", html_entity_decode($html, ENT_QUOTES));
        $this->assertStringContainsString('href="/packages/6kw-hybrid-solar-pv-diy-kit"', $html);
        $this->assertStringContainsString('278,425', $html);
        $packages = strpos($html, 'id="packages-title"');
        $diy = strpos($html, 'id="diy-title"');
        $this->assertNotFalse($diy);
        if ($packages !== false) {
            $this->assertGreaterThan($packages, $diy);
        }
    }

    public function test_home_hides_the_section_while_the_kit_is_a_draft(): void
    {
        $this->seed();
        $this->makeKit('draft');
        $this->get('/')->assertOk()->assertDontSee('id="diy-title"', false);
    }

    public function test_packages_diy_filter_and_group(): void
    {
        $this->seed();
        $this->makeKit();
        $html = $this->get('/packages?type=diy')->assertOk()->getContent();
        $this->assertStringContainsString('6kW Hybrid Solar PV DIY Kit', $html);
        $this->assertStringContainsString('data-pkg-group="diy"', $html);
        $this->assertStringNotContainsString('data-pkg-group="duo"', $html);
        $this->get('/packages?type=materials')->assertOk()->assertSee('data-pkg-group="diy"', false);
        $menu = $this->get('/')->getContent();
        $this->assertStringContainsString('/packages?type=diy', $menu);
    }
}
