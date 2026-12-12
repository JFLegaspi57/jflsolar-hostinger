<?php

namespace Tests\Feature;

use App\Mail\CampaignMail;
use App\Models\User;
use App\Support\Campaigns;
use App\Support\Newsletter;
use App\Support\NewsletterAuto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewsletterAutoTest extends TestCase
{
    use RefreshDatabase;

    private string $slug;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Cache::flush();
        $this->slug = (string) array_key_first(Campaigns::all());
        for ($i = 1; $i <= 12; $i++) {
            Newsletter::subscribe("auto{$i}@example.com", null, 'test');
        }
    }

    protected function tearDown(): void
    {
        foreach (array_keys(Campaigns::all()) as $s) {
            NewsletterAuto::set($s, false);
        }
        parent::tearDown();
    }

    public function test_off_by_default_nothing_is_sent_after_page_visits(): void
    {
        Mail::fake();
        $this->get('/')->assertOk();
        Mail::assertNothingSent();
    }

    public function test_switched_on_it_sends_a_small_batch_at_most_every_ten_minutes_until_everyone_has_it(): void
    {
        Mail::fake();
        $owner = User::query()->create(['name' => 'Owner', 'email' => 'owner@jflsolar.test', 'password' => 'a long test password', 'role' => 'owner', 'active' => true, 'must_change_password' => false]);
        $this->actingAs($owner, 'web')->post('/admin/subscribers/newsletter/'.$this->slug.'/auto', ['on' => '1'])->assertRedirect('/admin/subscribers#newsletters');
        $this->assertTrue(NewsletterAuto::on($this->slug));
        $waiting = Campaigns::waitingCount($this->slug);

        NewsletterAuto::tick();
        $this->assertSame(NewsletterAuto::BATCH, Campaigns::sentCount($this->slug));
        NewsletterAuto::tick();   // within 10 minutes: nothing more
        $this->assertSame(NewsletterAuto::BATCH, Campaigns::sentCount($this->slug));

        for ($i = 0; $i < 10 && Campaigns::waitingCount($this->slug) > 0; $i++) {
            Cache::forget('newsletter-auto-lock');
            NewsletterAuto::tick();
        }
        $this->assertSame(0, Campaigns::waitingCount($this->slug));
        $this->assertSame($waiting, Campaigns::sentCount($this->slug));
        Mail::assertSent(CampaignMail::class, $waiting);

        $this->get('/admin/subscribers')->assertSee('Automatic: ON.')->assertSee('Everyone has it.');
        $this->post('/admin/subscribers/newsletter/'.$this->slug.'/auto', ['on' => '0']);
        $this->assertFalse(NewsletterAuto::on($this->slug));
    }

    public function test_the_daily_allowance_is_respected(): void
    {
        Mail::fake();
        NewsletterAuto::set($this->slug, true);
        Campaigns::ensureTable();
        $rows = [];
        for ($i = 0; $i < NewsletterAuto::dailyLimit(); $i++) {
            $rows[] = ['campaign' => 'older-one', 'email' => "x{$i}@example.com", 'sent_at' => now()->subHours(2)];
        }
        \Illuminate\Support\Facades\DB::table('newsletter_sends')->insert($rows);

        NewsletterAuto::tick();
        Mail::assertNothingSent();
        $this->assertSame(0, Campaigns::sentCount($this->slug));
    }
}
