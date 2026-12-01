<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\ChatLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Cache::flush();
        config(['chatbot.enabled' => true, 'chatbot.api_key' => 'test-key', 'chatbot.model' => 'claude-haiku-5-5']);
    }

    private function staff(): User
    {
        return User::query()->create(['name' => 'Owner', 'email' => 'owner@jflsolar.test', 'password' => 'a long test password', 'role' => 'owner', 'active' => true, 'must_change_password' => false]);
    }

    public function test_chats_are_saved_and_staff_can_read_them(): void
    {
        Http::fakeSequence('api.anthropic.com/*')
            ->push(['content' => [['type' => 'text', 'text' => 'Yes, the [Jinko 650W](/products/jinko-solar-650w-bifacial-panel) is **₱6,300**.']], 'stop_reason' => 'end_turn'])
            ->push(['content' => [['type' => 'text', 'text' => 'Opo, available po.']], 'stop_reason' => 'end_turn']);

        $cid = '3f2a9c1e-1111-4222-8333-944455556666';
        $this->postJson('/chat', ['cid' => $cid, 'page' => '/products', 'messages' => [['role' => 'user', 'content' => 'Do you have 650W panels?']]], ['User-Agent' => 'Mozilla/5.0 (iPhone)'])->assertOk();
        $this->postJson('/chat', ['cid' => $cid, 'page' => '/products', 'messages' => [
            ['role' => 'user', 'content' => 'Do you have 650W panels?'],
            ['role' => 'assistant', 'content' => 'Yes, the [Jinko 650W](/products/jinko-solar-650w-bifacial-panel) is **₱6,300**.'],
            ['role' => 'user', 'content' => 'Meron po ba kayo ngayon?'],
        ]])->assertOk();

        $this->assertSame(1, ChatLog::query()->count());
        $row = ChatLog::query()->first();
        $this->assertSame(2, (int) $row->questions);
        $this->assertSame('fil', $row->lang);
        $this->assertSame('/products', $row->page);
        $this->assertCount(4, ChatLog::messages($row));
        $this->assertStringNotContainsString('127.0.0.1', json_encode($row));

        $this->get('/admin/chats')->assertRedirect('/admin/login');
        $this->actingAs($this->staff(), 'web');
        $this->get('/admin/chats')->assertOk()->assertSee('Do you have 650W panels?')->assertSee('2 questions')->assertSee('Filipino');
        $this->get('/admin/chats?q=Meron')->assertOk()->assertSee('Do you have 650W panels?');
        $this->get('/admin/chats?q=inverter')->assertOk()->assertSee('No chats with');
        // New chat: badge in the menu, highlighted in the list, and in the pop-up check; opening it marks it read.
        $this->get('/admin/chats')->assertSee('data-new-chats', false)->assertSee('Mark all as read (1)');
        $this->getJson('/admin/chats/new-count')->assertOk()->assertJson(['count' => 1, 'latest' => ['id' => $row->id, 'text' => 'Meron po ba kayo ngayon?']]);
        $this->get('/admin/chats/'.$row->id)->assertOk()
            ->assertSee('Opo, available po.')
            ->assertSee('<a href="/products/jinko-solar-650w-bifacial-panel"', false)
            ->assertSee('<strong>₱6,300</strong>', false);
        $this->getJson('/admin/chats/new-count')->assertJson(['count' => 0]);
        $this->get('/admin/chats')->assertDontSee('Mark all as read');
        $this->get('/admin')->assertSee('View Buckny chats');

        $this->post('/admin/chats/'.$row->id.'/delete')->assertRedirect('/admin/chats');
        $this->assertSame(0, ChatLog::query()->count());
    }

    public function test_long_chats_keep_their_beginning_and_old_chats_are_pruned(): void
    {
        $msgs = [];
        for ($i = 1; $i <= 13; $i++) {
            $msgs[] = ['role' => 'user', 'content' => "Q$i"];
            ChatLog::record('chat-abcdefgh', array_slice($msgs, -23), "A$i", false, '1.2.3.4', '/', 'en', null);
            $msgs[] = ['role' => 'assistant', 'content' => "A$i"];
        }
        $all = ChatLog::messages(ChatLog::query()->first());
        $this->assertCount(26, $all);
        $this->assertSame('Q1', $all[0]['content']);

        ChatLog::query()->update(['last_at' => now()->subDays(ChatLog::KEEP_DAYS + 1)]);
        $this->assertSame(1, ChatLog::prune());
    }

    public function test_staff_can_take_over_a_chat_and_chat_live(): void
    {
        Http::fakeSequence('api.anthropic.com/*')
            ->push(['content' => [['type' => 'text', 'text' => 'Hello! How can I help?']], 'stop_reason' => 'end_turn'])
            ->push(['content' => [['type' => 'text', 'text' => 'Buckny again here.']], 'stop_reason' => 'end_turn']);
        $cid = '5b2a9c1e-1111-4222-8333-944455556666';
        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi']]])->assertOk()->assertJson(['count' => 2]);
        $row = ChatLog::query()->first();

        // Visitors only see the chat as live once staff take it over.
        $this->getJson('/chat/poll?cid='.$cid.'&since=2')->assertJson(['live' => false, 'count' => 2, 'messages' => []]);
        $this->postJson('/chat/live', ['cid' => $cid, 'text' => 'Anyone there?'])->assertStatus(409);

        $this->actingAs(User::query()->create(['name' => 'JF Legaspi', 'email' => 'jf@jflsolar.test', 'password' => 'a long test password', 'role' => 'owner', 'active' => true, 'must_change_password' => false]));
        $this->get('/admin/chats/'.$row->id)->assertSee('Take over this chat');
        $this->post('/admin/chats/'.$row->id.'/takeover')->assertRedirect('/admin/chats/'.$row->id.'#reply');
        $this->post('/admin/chats/'.$row->id.'/reply', ['text' => 'Hi, JF here. What system are you planning?'])->assertRedirect();
        $this->get('/admin/chats/'.$row->id)->assertSee('Hand back to Buckny')->assertSee('JF · JFL Solar');
        $this->get('/admin/chats')->assertSee('Live');

        // The visitor's chat picks up the note and the reply; their messages go to staff, not to Buckny.
        $this->getJson('/chat/poll?cid='.$cid.'&since=2')->assertJson(['live' => true, 'agent' => 'JF', 'count' => 4, 'messages' => [
            ['i' => 2, 'role' => 'note', 'content' => 'JF from JFL Solar joined the chat.'],
            ['i' => 3, 'role' => 'agent', 'name' => 'JF', 'content' => 'Hi, JF here. What system are you planning?'],
        ]]);
        $this->postJson('/chat/live', ['cid' => $cid, 'text' => 'A 10kW hybrid'])->assertOk()->assertJson(['live' => true, 'count' => 5]);
        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi'], ['role' => 'assistant', 'content' => 'Hello! How can I help?\n\nHi, JF here.'], ['role' => 'user', 'content' => 'With 2 batteries']]])
            ->assertOk()->assertJson(['live' => true, 'count' => 6]);
        Http::assertSentCount(1);
        $this->getJson('/admin/chats/'.$row->id.'/poll?since=4')->assertJson(['live' => true, 'count' => 6, 'messages' => [['role' => 'user', 'content' => 'A 10kW hybrid'], ['role' => 'user', 'content' => 'With 2 batteries']]]);

        // Handing back: Buckny answers again and the whole conversation stays in one record.
        $this->post('/admin/chats/'.$row->id.'/release')->assertRedirect();
        $this->getJson('/chat/poll?cid='.$cid.'&since=6')->assertJson(['live' => false, 'messages' => [['role' => 'note', 'content' => 'JF left the chat. Buckny is back to help you.']]]);
        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi'], ['role' => 'assistant', 'content' => 'Hello!'], ['role' => 'user', 'content' => 'Thanks, and the price?']]])
            ->assertOk()->assertJson(['reply' => 'Buckny again here.', 'count' => 9]);
        $roles = array_column(ChatLog::messages(ChatLog::query()->first()), 'role');
        $this->assertSame(['user', 'assistant', 'note', 'agent', 'user', 'user', 'note', 'user', 'assistant'], $roles);
    }

    public function test_a_takeover_lapses_when_staff_stop_replying(): void
    {
        Http::fake(['api.anthropic.com/*' => Http::response(['content' => [['type' => 'text', 'text' => 'Buckny here.']], 'stop_reason' => 'end_turn'])]);
        $cid = '6b2a9c1e-1111-4222-8333-944455556666';
        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi']]])->assertOk();
        $row = ChatLog::query()->first();
        ChatLog::takeOver($row, 'JF');
        ChatLog::query()->update(['agent_at' => now()->subMinutes(ChatLog::LIVE_MINUTES + 1)]);

        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi'], ['role' => 'assistant', 'content' => 'Buckny here.'], ['role' => 'user', 'content' => 'Hello?']]])
            ->assertOk()->assertJson(['reply' => 'Buckny here.']);
        $this->assertNull(ChatLog::query()->first()->agent);
    }

    public function test_privacy_policy_and_widget_say_chats_are_kept(): void
    {
        $this->get('/privacy')->assertSee('We keep chat conversations for '.ChatLog::KEEP_DAYS.' days');
        $this->get('/')->assertSee('Chats are saved for 90 days and remembered on this device')->assertSee('window.localStorage', false);
        $this->get('/privacy')->assertSee('keeps the chat on your device');
    }

    public function test_each_chat_can_be_deleted_from_the_list_and_the_chat_page_is_a_chat_window(): void
    {
        Http::fake(['api.anthropic.com/*' => Http::response(['content' => [['type' => 'text', 'text' => 'Hi there.']], 'stop_reason' => 'end_turn'])]);
        $this->postJson('/chat', ['cid' => '7b2a9c1e-1111-4222-8333-944455556666', 'messages' => [['role' => 'user', 'content' => 'First chat']]])->assertOk();
        $this->postJson('/chat', ['cid' => '8b2a9c1e-1111-4222-8333-944455556666', 'messages' => [['role' => 'user', 'content' => 'Second chat']]])->assertOk();
        $this->actingAs(User::query()->create(['name' => 'JF Legaspi', 'email' => 'jf2@jflsolar.test', 'password' => 'a long test password', 'role' => 'owner', 'active' => true, 'must_change_password' => false]));
        $first = ChatLog::query()->where('cid', '7b2a9c1e-1111-4222-8333-944455556666')->first();

        $this->get('/admin/chats')->assertSee('/admin/chats/'.$first->id.'/delete', false)->assertSee('Delete permanently');
        $this->get('/admin/chats/'.$first->id)->assertSee('data-chat-window', false)->assertSee('Buckny is answering this chat');
        // Deleting from the list returns to the same list page; outside addresses are ignored.
        $this->post('/admin/chats/'.$first->id.'/delete', ['back' => '/admin/chats?view=all&page=1'])->assertRedirect('/admin/chats?view=all&page=1');
        $this->assertSame(1, ChatLog::query()->count());
        $other = ChatLog::query()->first();
        $this->post('/admin/chats/'.$other->id.'/delete', ['back' => 'https://evil.example/'])->assertRedirect('/admin/chats');
        $this->assertSame(0, ChatLog::query()->count());
    }

    public function test_visitors_can_react_and_staff_see_it_but_the_visitor_poll_does_not(): void
    {
        Http::fake(['api.anthropic.com/*' => Http::response(['content' => [['type' => 'text', 'text' => 'Hello! How can I help?']], 'stop_reason' => 'end_turn'])]);
        $cid = '7c2a9c1e-1111-4222-8333-944455550000';
        $this->postJson('/chat', ['cid' => $cid, 'messages' => [['role' => 'user', 'content' => 'Hi']]])->assertOk()->assertJson(['count' => 2]);

        $this->postJson('/chat/react', ['cid' => $cid, 'emoji' => '👍', 'text' => 'Hello! How can I help?'])->assertOk()->assertJson(['count' => 3]);
        $this->postJson('/chat/react', ['cid' => $cid, 'emoji' => '💩', 'text' => 'x'])->assertStatus(422);
        $this->postJson('/chat/react', ['cid' => 'nochat-0000-1111', 'emoji' => '👍', 'text' => 'x'])->assertStatus(404);
        $this->postJson('/chat/react', ['cid' => $cid, 'emoji' => '', 'text' => 'Hello! How can I help?'])->assertOk()->assertJson(['count' => 4]);

        $row = ChatLog::query()->first();
        $notes = array_column(array_slice(ChatLog::messages($row), 2), 'content');
        $this->assertSame(['Visitor reacted 👍 to “Hello! How can I help?”', 'Visitor removed their reaction to “Hello! How can I help?”'], $notes);
        // The visitor's own reactions are not sent back to them as notes.
        $this->getJson('/chat/poll?cid='.$cid.'&since=2')->assertJson(['count' => 4, 'messages' => []]);

        $this->actingAs(User::query()->create(['name' => 'JF Legaspi', 'email' => 'jf2@jflsolar.test', 'password' => 'a long test password', 'role' => 'owner', 'active' => true, 'must_change_password' => false]));
        $this->get('/admin/chats/'.$row->id)->assertSee('Visitor reacted 👍 to “Hello! How can I help?”');
    }
}
