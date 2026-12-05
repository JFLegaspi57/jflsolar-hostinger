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
            ->assertSee('Production Forecast')->assertSee('Financial Analysis')->assertSee('Internal Rate of Return')->assertDontSee('(IRR)')->assertSee('Return On Investment')->assertDontSee('Amortization period')->assertDontSee('Number of modules')->assertDontSee('Number of inverter')->assertDontSee('Number of battery')->assertSee('100% on average')->assertSee('7.04 tons/yr')->assertSee('33.75%')
            ->assertSee('10,191 kWh')          // 9.1 kWp × 4 h × 365 × 80% − 50 W × 24 × 365
            ->assertSee('9.1 kWp')
            ->assertSee('₱2.30 /kWh')          // 468,100 ÷ (20 × 10,191)
            ->assertSee('3.0 years')           // 468,100 ÷ (10,191 × 15.551)
            ->assertSee('37.82 m²')            // 14 × 2.382 × 1.134
            ->assertSee('₱468,100')
            ->assertSeeInOrder(['data-excl-box', 'data-install-box', 'Installation', 'Pickup and delivery', '</aside>'], false);
    }

    public function test_analysis_page_shows_formulas_and_this_packages_numbers(): void
    {
        $this->test_complete_package_shows_production_and_payback();
        // Visitors and members: no links to the analysis, and the page itself is staff only.
        $this->get('/packages/t-overview')->assertDontSee('/packages/t-overview/solar-analysis', false)->assertDontSee('How these figures are calculated');
        $this->get('/packages/t-overview/solar-analysis')->assertNotFound();
        $this->get('/packages/t-overview/quotation')->assertDontSee('solar-analysis');
        $staff = \App\Models\User::query()->create(['name' => 'Staff', 'email' => 'staff@jflsolar.test', 'password' => 'a long test password', 'role' => 'editor', 'active' => true, 'must_change_password' => false]);
        $this->actingAs($staff, 'web');
        $this->get('/packages/t-overview')->assertSee('href="/packages/t-overview/solar-analysis"', false)->assertSee('(staff only)')
            ->assertDontSee('/packages/t-overview/solar-analysis#', false);
        $this->get('/packages/t-overview/solar-analysis')->assertOk()
            ->assertSee('production forecast and financial analysis')
            ->assertSee('9.1 kWp × 4 hrs × 365 days = 13,286 kWh')
            ->assertSee('13,286 kWh × 80% = 10,629 kWh')
            ->assertSee('50 W × 24 hrs × 365 days = 438 kWh')
            ->assertSee('14 modules × 650 W')
            ->assertSee('33.86% a year')
            ->assertSee('Internal Rate of Return')
            ->assertSee('33.75%')
            ->assertSee('0.691');
        $this->get('/packages/nope/solar-analysis')->assertNotFound();
    }

    public function test_quotation_includes_production_forecast_and_financial_analysis(): void
    {
        $this->seed();
        Package::query()->where('slug', '6kw-hybrid-pv-system')->delete();
        Package::query()->create([
            'slug' => '6kw-hybrid-pv-system', 'name' => '6kW Hybrid PV System', 'description' => '', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false, 'pricing_mode' => 'fixed',
            'array_kwp' => 9.1, 'price_php' => 468100,
            'components' => [['label' => 'Solar panels', 'detail' => 'Jinko 650W', 'quantity' => '14']],
        ]);
        PublicContent::flush();

        $res = $this->get('/packages/6kw-hybrid-pv-system/quotation')->assertOk()
            ->assertSee('6. Production Forecast &amp; Financial Analysis', false)
            ->assertSee('10,191 kWh')->assertSee('100% on average')->assertSee('33.75%')->assertSee('3.0 years')
            ->assertSee('₱2.30 /kWh')->assertSee('37.82 m²')->assertSee('7. Mode of Payment');
        if (getenv('DUMP_QUOTE')) {
            file_put_contents(getenv('DUMP_QUOTE'), $res->getContent());
        }
    }
}
