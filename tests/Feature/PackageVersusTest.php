<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageVersusTest extends TestCase
{
    use RefreshDatabase;

    private function package(string $slug, float $price, float $kwp, int $panels, string $inv, string $bat, string $batDetail): Package
    {
        return Package::query()->create([
            'slug' => $slug, 'name' => 'Pkg '.$slug, 'description' => '', 'summary' => 'Complete package', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false,
            'inverter_kw' => 6, 'array_kwp' => $kwp, 'battery_kwh' => 16, 'pricing_mode' => 'fixed', 'price_php' => $price,
            'components' => [
                ['label' => 'Hybrid inverter', 'detail' => 'GoodWe 6kW Single Phase Hybrid Inverter (GW6000-ES-C10)', 'quantity' => '1', 'products' => [$inv]],
                ['label' => 'Solar panels', 'detail' => 'Jinko Solar 650W Bifacial Solar Panel', 'quantity' => (string) $panels],
                ['label' => 'Battery', 'detail' => $batDetail, 'quantity' => '1', 'products' => [$bat]],
                ['label' => 'Battery breaker', 'detail' => 'DC MCCB 160A', 'quantity' => '1'],
            ],
        ]);
    }

    public function test_introductory_and_full_pages_compare_the_same_size(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        $this->package('6kw-hybrid-pv-system-introductory', 380175, 6.5, 10, 'goodwe-gw6000-es-c10-hybrid-inverter', 'alltopelec-16-5kwh-battery', 'Alltopelec (ATE) 16.5kWh LiFePO4 Battery');
        $this->package('6kw-hybrid-pv-system', 477155, 9.1, 14, 'goodwe-gw6000-es-c10-hybrid-inverter', 'goodwe-lynx-a-g4-16kwh-battery', 'GoodWe Lynx A G4 16kWh LiFePO4 Battery');
        PublicContent::flush();

        $intro = $this->get('/packages/6kw-hybrid-pv-system-introductory')->assertOk()->getContent();
        $this->assertStringContainsString('data-package-versus', $intro);
        $this->assertStringContainsString('6kW Introductory vs 6kW Full Package', $intro);
        $this->assertStringContainsString('₱380,175', $intro);
        $this->assertStringContainsString('₱477,155', $intro);
        $this->assertStringContainsString('10 × Jinko Solar 650W Bifacial Solar Panel (6.5 kWp)', $intro);
        $this->assertStringContainsString('10 years replacement on inverter and battery', $intro);
        $this->assertStringContainsString('Double warranty', $intro);
        $this->assertStringContainsString('View the 6kW Full Package', $intro);
        $this->assertStringContainsString('/packages/compare?p=6kw-hybrid-pv-system-introductory&amp;p=6kw-hybrid-pv-system', $intro);
        // Above the components list.
        $this->assertLessThan(strpos($intro, 'data-components-list') ?: PHP_INT_MAX, strpos($intro, 'data-package-versus'));

        $full = $this->get('/packages/6kw-hybrid-pv-system')->assertOk()->getContent();
        $this->assertStringContainsString('data-package-versus', $full);
        $this->assertStringContainsString('View the 6kW Introductory Package', $full);
    }

    public function test_no_comparison_without_a_partner(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        $this->package('8kw-hybrid-pv-system', 500000, 10.4, 16, 'goodwe-gw8000-es-c10-hybrid-inverter', 'goodwe-lynx-a-g4-16kwh-battery', 'GoodWe Lynx');
        PublicContent::flush();
        $this->assertStringNotContainsString('data-package-versus', $this->get('/packages/8kw-hybrid-pv-system')->assertOk()->getContent());
    }
}
