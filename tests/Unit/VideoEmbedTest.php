<?php

namespace Tests\Unit;

use App\Support\VideoEmbed;
use PHPUnit\Framework\TestCase;

class VideoEmbedTest extends TestCase
{
    public function test_facebook_reel_line_becomes_vertical_player(): void
    {
        $e = VideoEmbed::fromLine('🎥 [Watch the video](https://www.facebook.com/reel/1198579796017675)');
        $this->assertNotNull($e);
        $this->assertTrue($e['vertical']);
        $this->assertStringStartsWith('https://www.facebook.com/plugins/video.php?href=', $e['src']);
    }

    public function test_youtube_link_becomes_player(): void
    {
        $e = VideoEmbed::fromLine('[Video](https://www.youtube.com/watch?v=dQw4w9WgXcQ)');
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $e['src']);
        $this->assertFalse($e['vertical']);
    }

    public function test_other_links_and_text_stay_paragraphs(): void
    {
        $this->assertNull(VideoEmbed::fromLine('[Our shop](https://www.jflsolar.ph/products)'));
        $this->assertNull(VideoEmbed::fromLine('Read more at [Facebook](https://www.facebook.com/reel/1) and more text'));
        $this->assertNull(VideoEmbed::fromLine('[Page](https://www.facebook.com/jflegaspifb)'));
        $this->assertNull(VideoEmbed::fromLine('[x](http://www.facebook.com/reel/1)'));
    }
}
