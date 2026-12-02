<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackagePricingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pricing_page_explains_complete_packages_per_kwp(): void
    {
        $this->seed();
        Package::query()->create([
            'slug' => 't-6kw-full', 'name' => 'Test 6kW Hybrid PV System', 'description' => '', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'components' => [], 'status' => 'published', 'is_sample' => false,
            'inverter_kw' => 6, 'array_kwp' => 9.1, 'battery_kwh' => 16, 'price_php' => 468100,
        ]);
        PublicContent::flush();

        $this->get('/packages/pricing')->assertOk()
            ->assertSee('data-package-pricing', false)
            ->assertSee('Test 6kW Hybrid PV System')
            ->assertSee('9.1 kWp')
            ->assertSee('₱51,400')
            ->assertSee('How to compare quotations fairly')
            ->assertSee('Rapid shutdown device');

        $this->get('/packages?type=complete')->assertOk()->assertSee('href="/packages/pricing"', false);
    }
}
