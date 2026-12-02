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
            ->assertSee('Solar PV System Overview')
            ->assertSee('11,830 kWh')          // 9.1 kWp × 1,300
            ->assertSee('9.1 kWp')
            ->assertSee('₱1.67 /kWh')
            ->assertSee('2.5 – 3.0 years')
            ->assertSee('38 m²')               // 14 × 2.701
            ->assertSee('8,087 kg/year');
    }
}
