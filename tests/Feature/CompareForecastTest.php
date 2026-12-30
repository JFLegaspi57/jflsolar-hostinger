<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompareForecastTest extends TestCase
{
    use RefreshDatabase;

    public function test_compare_page_shows_the_forecast_and_no_reviews(): void
    {
        $this->seed();
        Package::query()->update(['status' => 'draft']);
        foreach ([['6kw-hybrid-pv-system-introductory', 380175, 6.5], ['6kw-hybrid-pv-system', 477155, 9.1]] as [$slug, $price, $kwp]) {
            Package::query()->create([
                'slug' => $slug, 'name' => 'Pkg '.$slug, 'description' => '', 'summary' => 'Complete package', 'package_type' => 'installed_system',
                'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false,
                'inverter_kw' => 6, 'array_kwp' => $kwp, 'battery_kwh' => 16, 'pricing_mode' => 'fixed', 'price_php' => $price, 'components' => [],
            ]);
        }
        PublicContent::flush();

        $this->get('/packages/compare?p=6kw-hybrid-pv-system-introductory&p=6kw-hybrid-pv-system')->assertOk()
            ->assertDontSee('What people say about us')
            ->assertSee('Annual production')->assertSee('7,154 kWh')->assertSee('10,191 kWh')
            ->assertSee('Internal Rate of Return')->assertSee('Electricity production cost');
    }
}
