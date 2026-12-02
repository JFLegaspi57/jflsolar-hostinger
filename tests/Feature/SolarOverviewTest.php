<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SolarOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_package_shows_production_and_payback(): void
    {
        $this->seed();
        Package::query()->create([
            'slug' => 't-overview', 'name' => 'Overview Test', 'description' => '', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false, 'pricing_mode' => 'fixed',
            'array_kwp' => 9.1, 'price_php' => 468100,
            'components' => [['label' => 'Solar panels', 'detail' => 'Jinko 650W', 'quantity' => '14']],
        ]);
        PublicContent::flush();

        $this->get('/packages/t-overview')->assertOk()
            ->assertSee('Production Forecast')->assertSee('Financial Analysis')->assertSee('Number of modules')->assertSee('100% of about 1,070 kWh a month')->assertSee('8.88 tons a year')->assertSee('42.65%')
            ->assertSee('12,848 kWh')          // 9.1 kWp × 4 h × 365 − 50 W × 24 × 365
            ->assertSee('9.1 kWp')
            ->assertSee('₱1.82 /kWh')          // 468,100 ÷ (20 × 12,848)
            ->assertSee('2.3 years')           // 468,100 ÷ (12,848 × 15.551)
            ->assertSee('37.82 m²')            // 14 × 2.382 × 1.134
            ->assertSee('₱468,100');
    }

    public function test_analysis_page_shows_formulas_and_this_packages_numbers(): void
    {
        $this->test_complete_package_shows_production_and_payback();
        $this->get('/packages/t-overview')->assertSee('href="/packages/t-overview/solar-analysis#production"', false);
        $this->get('/packages/t-overview/solar-analysis')->assertOk()
            ->assertSee('production forecast and financial analysis')
            ->assertSee('9.1 kWp × 4 hrs × 365 days = 13,286 kWh')
            ->assertSee('50 W × 24 hrs × 365 days = 438 kWh')
            ->assertSee('14 modules × 650 W')
            ->assertSee('42.68% a year')
            ->assertSee('Internal rate of return (IRR)')
            ->assertSee('42.65%')
            ->assertSee('0.691');
        $this->get('/packages/nope/solar-analysis')->assertNotFound();
    }
}
