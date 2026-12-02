<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Product;
use App\Support\PackageCustomizer;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageCustomizeAddPartsTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_remove_and_add_parts_and_unavailable_parts_are_not_offered(): void
    {
        $this->seed();
        $tpl = Product::query()->where('status', 'published')->firstOrFail();
        $products = collect([1, 2, 3])->map(function ($i) use ($tpl) {
            $p = $tpl->replicate();
            $p->slug = 't-part-'.$i; $p->name = 'Test Part '.$i; $p->price_php = 100 * $i; $p->pricing_mode = 'fixed'; $p->availability = 'available';
            $p->save();

            return $p;
        });
        $this->assertCount(3, $products);
        [$a, $b, $c] = $products;
        Product::query()->whereKey($c->id)->update(['availability' => 'unavailable']);
        $pkg = Package::query()->create([
            'slug' => 't-custom', 'name' => 'Custom Test', 'description' => '', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false, 'price_php' => 100000, 'pricing_mode' => 'fixed',
            'components' => [['label' => 'Part A', 'detail' => '', 'quantity' => '2', 'products' => [$a->slug, $c->slug]]],
        ]);
        PublicContent::flush();
        $pkg = PublicContent::package('t-custom');
        $lines = PackageCustomizer::lines($pkg);
        $this->assertCount(1, $lines[0]['options']);
        $choice = PackageCustomizer::choose($pkg, $lines, ['q' => [0 => 0], 'a' => [$b->slug => 3, $c->slug => 1]]);
        $this->assertSame(0, $choice['lines'][0]['quantity']);
        $this->assertCount(1, $choice['added']);
        $this->assertEqualsWithDelta(100000 - 2 * (float) $a->price_php + 3 * (float) $b->price_php, $choice['total'], 0.01);
        $this->assertStringContainsString('Part A: removed', PackageCustomizer::summary($pkg, $choice));
        $this->assertStringContainsString('Added: 3 ×', PackageCustomizer::summary($pkg, $choice));

        $this->get('/packages/t-custom')->assertOk()->assertSee('data-add-part', false)->assertSee('Add a part');
    }

    public function test_quotation_follows_the_customized_setup(): void
    {
        $this->seed();
        $tpl = \App\Models\Product::query()->where('status', 'published')->firstOrFail();
        $mk = function ($slug, $name, $price) use ($tpl) { $p = $tpl->replicate(); $p->slug = $slug; $p->name = $name; $p->brand = 'Generic'; $p->model = null; $p->price_php = $price; $p->pricing_mode = 'fixed'; $p->availability = 'available'; $p->save(); return $p; };
        $mk('t-inv', 'Test Inverter', 1000);
        $mk('t-extra', 'Test Extra Part', 50);
        \App\Models\Package::query()->where('slug', '6kw-hybrid-pv-system')->delete();
        \App\Models\Package::query()->create([
            'slug' => '6kw-hybrid-pv-system', 'name' => '6kW Hybrid PV System', 'description' => '', 'package_type' => 'installed_system',
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false, 'price_php' => 10000, 'pricing_mode' => 'fixed',
            'components' => [['label' => 'Hybrid inverter', 'detail' => '', 'quantity' => '1', 'products' => ['t-inv']], ['label' => 'Cable tray', 'detail' => 'Hinged', 'quantity' => '1']],
        ]);
        PublicContent::flush();

        $plain = $this->get('/packages/6kw-hybrid-pv-system/quotation')->assertOk();
        $plain->assertSee('Test Inverter')->assertSee('₱10,000.00')->assertDontSee('CUSTOMIZED');

        $this->get('/packages/6kw-hybrid-pv-system/quotation?q[0]=0&a[t-extra]=4')->assertOk()
            ->assertDontSee('Test Inverter')->assertSee('Test Extra Part')->assertSee('Added Parts')
            ->assertSee('ESTIMATED PRICE, CUSTOMIZED SETUP')->assertSee('₱9,200.00');
    }
}
