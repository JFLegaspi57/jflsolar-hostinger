<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAvailabilityDotTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_cards_show_a_green_or_red_availability_dot(): void
    {
        $this->seed();
        $products = Product::query()->orderBy('id')->get();
        $this->assertGreaterThan(1, $products->count());
        Product::query()->update(['availability' => 'available']);
        $products->first()->forceFill(['availability' => 'unavailable'])->save();
        $products->last()->forceFill(['availability' => 'preorder'])->save();
        PublicContent::flush();

        $this->get('/products')->assertOk()
            ->assertSee('data-availability-dot="available"', false)
            ->assertSee('data-availability-dot="unavailable"', false)
            ->assertSee('#16a34a', false)
            ->assertSee('#dc2626', false)
            ->assertSee('data-availability-dot="preorder"', false)
            ->assertSee('#ffaf00', false);
    }
}
