<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsHotTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_whats_hot_just_before_the_customer_reviews(): void
    {
        $this->seed();
        $html = $this->get('/')->assertOk()->assertSee("What's Hot", false)->assertSee('whats-hot-perfect-pair-web7-1600.jpg', false)->getContent();
        $hot = strpos($html, 'data-whats-hot');
        $this->assertNotFalse($hot);
        foreach (['/images/whats-hot-perfect-pair-web7-960.webp', '/images/whats-hot-perfect-pair-web7-1600.webp', '/images/whats-hot-perfect-pair-web7-960.jpg', '/images/whats-hot-perfect-pair-web7-1600.jpg'] as $f) {
            $this->assertFileExists(public_path(ltrim($f, '/')));
        }
        $reviews = strpos($html, 'aria-labelledby="reviews-title"', $hot);
        $this->assertNotFalse($reviews);
        $this->assertGreaterThan($hot, $reviews);
    }
}
