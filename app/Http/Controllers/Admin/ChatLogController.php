<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ChatLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin → Buckny chats: read the chat assistant's conversations with visitors, and take a chat over to answer live. */
class ChatLogController extends Controller
{
    public function index(Request $request): View
    {
        $view = $request->query('view') === 'callback' ? 'callback' : 'all';
        $search = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $visitor = preg_match('/^[0-9a-f]{16}$/', (string) $request->query('visitor')) ? (string) $request->query('visitor') : null;

        $query = ChatLog::query()->orderByDesc('last_at');
        if ($view === 'callback') {
            $query->where('callback', true);
        }
        if ($visitor) {
            $query->where('visitor', $visitor);
        }
        if ($search !== '') {
            $query->where('messages', 'like', '%'.addcslashes($search, '%_\\').'%');
        }

        return view('admin.chats.index', [
            'chats' => $query->paginate(30)->withQueryString(),
            'view' => $view,
            'search' => $search,
            'visitor' => $visitor,
            'counts' => ['all' => ChatLog::query()->count(), 'callback' => ChatLog::query()->where('callback', true)->count()],
            'today' => ChatLog::todayCount(),
            'newCount' => ChatLog::newCount(),
        ]);
    }

    public function show(int $id): View
    {
        $chat = ChatLog::query()->where('id', $id)->first();
        abort_unless($chat, 404);
        ChatLog::markSeen($id);

        return view('admin.chats.show', [
            'chat' => $chat,
            'messages' => ChatLog::messages($chat),
            'others' => ChatLog::query()->where('visitor', $chat->visitor)->where('id', '!=', $chat->id)->count(),
            'live' => ChatLog::isLive($chat),
        ]);
    }

    /** "Mark all as read". */
    public function seenAll(): RedirectResponse
    {
        ChatLog::markSeen();

        return redirect('/admin/chats')->with('status', 'All chats marked as read.');
    }

    /** For the admin pop-up: how many new chats, and the newest one. */
    public function newCount(): \Illuminate\Http\JsonResponse
    {
        $latest = ChatLog::unseen()->orderByDesc('last_at')->first();
        $text = '';
        if ($latest) {
            $user = array_values(array_filter(ChatLog::messages($latest), fn ($m) => $m['role'] === 'user'));
            $text = \Illuminate\Support\Str::limit((string) (end($user)['content'] ?? ''), 90);
        }

        return response()->json(['count' => ChatLog::newCount(), 'latest' => $latest ? ['id' => $latest->id, 'text' => $text, 'callback' => (bool) $latest->callback] : null])
            ->header('Cache-Control', 'no-store');
    }

    /** Live chat: new messages since position N (JSON), for the open chat page to pick up every few seconds. */
    public function poll(Request $request, int $id): \Illuminate\Http\JsonResponse
    {
        $chat = ChatLog::query()->where('id', $id)->first();
        abort_unless($chat, 404);
        $since = (int) $request->query('since', 0);
        $messages = ChatLog::since($chat, $since);
        if ($messages && $request->boolean('visible')) {
            ChatLog::markSeen($id);
        }

        return response()->json([
            'live' => ChatLog::isLive($chat),
            'agent' => $chat->agent,
            'count' => count(ChatLog::messages($chat)),
            'messages' => $messages,
        ])->header('Cache-Control', 'no-store');
    }

    /** "Take over this chat": Buckny stops answering and the visitor chats with this staff member. */
    public function takeOver(Request $request, int $id): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $chat = ChatLog::query()->where('id', $id)->first();
        abort_unless($chat, 404);
        if (! ChatLog::isLive($chat)) {
            ChatLog::takeOver($chat, ChatLog::agentName((string) $request->user()->name));
        }

        return $this->back($request, $id, 'You are now chatting live. Buckny won’t answer until you hand the chat back.');
    }

    public function reply(Request $request, int $id): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $chat = ChatLog::query()->where('id', $id)->first();
        abort_unless($chat, 404);
        $data = $request->validate(['text' => ['required', 'string', 'max:2000']]);
        $agent = ChatLog::isLive($chat) ? (string) $chat->agent : ChatLog::agentName((string) $request->user()->name);
        if (! ChatLog::isLive($chat)) {
            ChatLog::takeOver($chat, $agent);
        }
        ChatLog::addAgentMessage($chat, $agent, trim($data['text']));

        return $this->back($request, $id, 'Reply sent.');
    }

    /** "Hand back to Buckny". */
    public function release(Request $request, int $id): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $chat = ChatLog::query()->where('id', $id)->first();
        abort_unless($chat, 404);
        if ($chat->agent) {
            ChatLog::release($chat);
        }

        return $this->back($request, $id, 'Chat handed back to Buckny.');
    }

    private function back(Request $request, int $id, string $status): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect('/admin/chats/'.$id.'#reply')->with('status', $status);
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        ChatLog::query()->where('id', $id)->delete();
        // From the list: go back to the same page and filter (only addresses of the chat list itself).
        $back = (string) $request->input('back', '');
        $back = preg_match('#^/admin/chats(\?[^\s]*)?$#', $back) ? $back : '/admin/chats';

        return redirect($back)->with('status', 'Chat deleted.');
    }
}
