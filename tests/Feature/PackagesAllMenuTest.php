<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagesAllMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_packages_menu_has_all_packages(): void
    {
        $this->seed();
        $html = $this->get('/')->assertOk()->getContent();
        $menu = substr($html, strpos($html, 'aria-label="Package types"'), 1500);
        $this->assertMatchesRegularExpression('#<a href="/packages"\s+class="nav-dd-link[^"]*">All Packages</a>#', $menu);
        $this->assertStringContainsString('Complete Packages', $menu);
    }

    public function test_home_features_6kw_duo_trio_and_complete_in_order(): void
    {
        $this->seed();
        foreach ([['6kw-duo-package-combo', '6kW Duo Package Combo', 'equipment_bundle'], ['6kw-trio-package-combo', '6kW Trio Package Combo', 'equipment_bundle'], ['6kw-hybrid-pv-system', '6kW Hybrid PV System', 'installed_system']] as [$slug, $name, $type]) {
            \App\Models\Package::query()->where('slug', $slug)->delete();
            \App\Models\Package::query()->create(['slug' => $slug, 'name' => $name, 'description' => '', 'summary' => 'x', 'package_type' => $type,
                'inclusions' => [], 'exclusions' => [], 'components' => [], 'status' => 'published', 'is_sample' => false, 'pricing_mode' => 'fixed', 'price_php' => 1000]);
        }
        \App\Support\PublicContent::flush();
        $html = $this->get('/')->assertOk()->getContent();
        $sec = substr($html, strpos($html, 'id="packages-title"'), 30000);
        $this->assertSeeInOrderString(['6kW Duo Package Combo', '6kW Trio Package Combo', '6kW Hybrid PV System'], $sec);
    }

    private function assertSeeInOrderString(array $needles, string $hay): void
    {
        $pos = 0;
        foreach ($needles as $n) {
            $p = strpos($hay, $n, $pos);
            $this->assertNotFalse($p, $n.' not found in order');
            $pos = $p + 1;
        }
    }
}
