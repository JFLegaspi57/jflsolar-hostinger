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
        $html = $this->get('/')->assertOk()->assertSee("What's Hot", false)->assertSee('whats-hot-goodwe-perfect-pair-1080.jpg', false)->getContent();
        $hot = strpos($html, 'data-whats-hot');
        $this->assertNotFalse($hot);
        foreach (['/images/whats-hot-goodwe-perfect-pair-640.webp', '/images/whats-hot-goodwe-perfect-pair-1080.webp', '/images/whats-hot-goodwe-perfect-pair-640.jpg', '/images/whats-hot-goodwe-perfect-pair-1080.jpg'] as $f) {
            $this->assertFileExists(public_path(ltrim($f, '/')));
        }
        $reviews = strpos($html, 'aria-labelledby="reviews-title"', $hot);
        $this->assertNotFalse($reviews);
        $this->assertGreaterThan($hot, $reviews);
    }
}
