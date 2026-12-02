<?php

namespace Tests\Feature;

use App\Models\MediaAsset;
use App\Models\Package;
use App\Models\Product;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageDatasheetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_page_lists_datasheets_of_its_main_components(): void
    {
        $this->seed();
        [$inv, $bat, $gone, $clamp] = Product::query()->where('status', 'published')->orderBy('id')->take(4)->get()->all();
        $inv->update(['availability' => 'available', 'brand' => 'GoodWe', 'model' => 'GW-TEST-1']);
        $bat->update(['availability' => 'available']);
        $gone->update(['availability' => 'unavailable']);
        $clamp->update(['availability' => 'available']);
        foreach ([$inv, $bat, $gone, $clamp] as $p) {
            MediaAsset::query()->create(['kind' => 'datasheet', 'storage_key' => 'products/'.$p->id.'/00000000-0000-4000-8000-'.str_pad((string) crc32($p->id), 12, '0', STR_PAD_LEFT), 'product_id' => $p->id, 'bytes' => 2048, 'widths' => []]);
        }
        $pkg = Package::query()->create([
            'slug' => 'ds-test', 'name' => 'Datasheet test', 'description' => '', 'package_type' => 'equipment_bundle',
            'components' => [
                ['label' => 'Hybrid Inverter', 'detail' => 'x', 'quantity' => '1 unit', 'products' => [$inv->slug, $gone->slug]],
                ['label' => 'Battery', 'detail' => 'x', 'quantity' => '1 unit', 'products' => [$bat->slug]],
                ['label' => 'Mounting System', 'detail' => 'x', 'quantity' => '1 lot', 'products' => [$clamp->slug]],
            ],
            'inclusions' => [], 'exclusions' => [], 'status' => 'published', 'is_sample' => false,
        ]);
        PublicContent::flush();

        $html = $this->get('/packages/ds-test')->assertOk()->assertSee('data-package-datasheets', false)->getContent();
        $section = substr($html, strpos($html, '<section aria-labelledby="datasheets-title"'), 6000);
        $section = substr($section, 0, strpos($section, '</section>'));
        $url = fn ($p) => MediaAsset::query()->where('product_id', $p->id)->where('kind', 'datasheet')->first()->url();
        $this->assertStringContainsString($url($inv), $section);
        $this->assertStringContainsString($url($bat), $section);
        $this->assertStringContainsString(e($inv->name), $section);
        $this->assertStringNotContainsString('GW-TEST-1', $section);   // model and file size are not shown
        $this->assertStringNotContainsString($url($gone), $section);   // currently unavailable
        $this->assertStringNotContainsString($url($clamp), $section);  // not a main component
    }
}
