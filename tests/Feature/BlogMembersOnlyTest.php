<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Member;
use App\Models\User;
use App\Support\Blog;
use App\Support\PublicContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogMembersOnlyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        PublicContent::flush();
        Blog::ensureTables();
        BlogPost::query()->create(['title' => 'Inside the factory', 'slug' => 'inside-the-factory', 'status' => 'published',
            'excerpt' => 'A short summary for the blog list.', 'members_only' => true,
            'body' => "First paragraph about the visit.\n## The line\nSecond paragraph about the line.\nThird paragraph, members only.\n- A list item for members"]);
    }

    public function test_visitors_see_the_opening_and_an_invitation_to_sign_up(): void
    {
        $this->get('/blog/inside-the-factory')->assertOk()
            ->assertSee('First paragraph about the visit.')->assertSee('The line')->assertSee('Second paragraph about the line.')
            ->assertDontSee('Third paragraph, members only.')->assertDontSee('A list item for members')
            ->assertSee('Join free to read the rest')
            ->assertSee('href="/signup?next=%2Fblog%2Finside-the-factory"', false)
            ->assertSee('href="/login?next=%2Fblog%2Finside-the-factory"', false)
            ->assertSee('"isAccessibleForFree":false', false);
        // The blog list still shows the excerpt to everyone.
        $this->get('/blog')->assertOk()->assertSee('A short summary for the blog list.');
    }

    public function test_posts_not_marked_members_only_are_public(): void
    {
        BlogPost::query()->create(['title' => 'Open to everyone', 'slug' => 'open-to-everyone', 'status' => 'published',
            'body' => "First paragraph for everyone.\n## More\nThe rest of the story, also public."]);
        $this->get('/blog/open-to-everyone')->assertOk()
            ->assertSee('The rest of the story, also public.')->assertDontSee('Join free to read the rest')
            ->assertDontSee('"isAccessibleForFree":false', false);
    }

    public function test_members_and_staff_read_the_whole_post(): void
    {
        $m = new Member;
        $m->forceFill(['name' => 'Maria Santos', 'email' => 'maria@example.com', 'password' => 'sunny days on the roof', 'status' => 'active'])->save();
        $this->actingAs($m, 'member')->get('/blog/inside-the-factory')->assertOk()
            ->assertSee('Third paragraph, members only.')->assertSee('A list item for members')->assertDontSee('Join free to read the rest');
        auth('member')->logout();

        $staff = User::query()->create(['name' => 'Editor', 'email' => 'editor@jflsolar.test', 'password' => 'a long test password', 'role' => 'editor', 'active' => true, 'must_change_password' => false]);
        $this->actingAs($staff, 'web')->get('/blog/inside-the-factory')->assertOk()->assertSee('Third paragraph, members only.');
    }
}
