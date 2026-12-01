<?php

namespace App\Http\Controllers;

use App\Support\ChatLog;
use App\Support\Chatbot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

/**
 * POST /chat — the website chat assistant (JSON in, JSON out).
 *
 * Live chat: staff can take a chat over in Admin → Buckny chats. While they do, the visitor's
 * messages are saved for staff instead of going to Buckny, and the chat picks up staff replies
 * by asking GET /chat/poll every few seconds (Hostinger has no websockets).
 */
class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        abort_unless(Chatbot::available(), 404);
        $cid = ChatLog::chatId($request->input('cid'));
        $row = ChatLog::find($cid);
        if ($row && ChatLog::isLive($row)) {
            $last = $request->input('messages');
            $last = is_array($last) && $last ? end($last) : null;

            return $this->toStaff($request, $row, is_array($last) && ($last['role'] ?? '') === 'user' ? $last['content'] ?? null : null);
        }
        if ($row && $row->agent) {
            ChatLog::release($row); // the takeover lapsed: Buckny answers again
        }

        [$messages, $error] = Chatbot::clean($request->input('messages'));
        if ($error) {
            return response()->json(['error' => $error], 422);
        }
        // Cost guards: per visitor per hour, and for the whole site per day.
        $visitor = 'chat-hour|'.hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
        if (RateLimiter::tooManyAttempts($visitor, (int) config('chatbot.per_visitor_hourly'))) {
            return response()->json(['error' => 'You’ve sent a lot of messages. Please wait a while, or call us directly.'], 429);
        }
        $day = 'chat-day|'.now('Asia/Manila')->toDateString();
        Cache::add($day, 0, now()->addDays(2));
        if ((int) Cache::get($day, 0) >= (int) config('chatbot.daily_cap')) {
            return response()->json(['error' => 'Our chat is busy right now. Please call or message us directly.'], 429);
        }
        RateLimiter::hit($visitor, 3600);
        Cache::increment($day);

        $lang = \App\Support\Lang::current($request);
        $result = Chatbot::reply($messages, (string) $request->ip(), $lang);
        ChatLog::record($cid, $messages, (string) $result['reply'], (bool) $result['callback'],
            (string) $request->ip(), is_string($request->input('page')) ? $request->input('page') : null, $lang, $request->userAgent());
        $saved = ChatLog::find($cid);

        return response()->json($result + ['count' => $saved ? count(ChatLog::messages($saved)) : 0]);
    }

    /** POST /chat/live — the visitor's message while a staff member is chatting with them. */
    public function live(Request $request): JsonResponse
    {
        abort_unless(Chatbot::available(), 404);
        $row = ChatLog::find(ChatLog::chatId($request->input('cid')));
        if (! $row || ! ChatLog::isLive($row)) {
            return response()->json(['live' => false], 409);
        }

        return $this->toStaff($request, $row, $request->input('text'));
    }

    /** GET /chat/poll?cid=…&since=N — new staff messages and notes, and whether staff are chatting. */
    public function poll(Request $request): JsonResponse
    {
        abort_unless(Chatbot::available(), 404);
        $cid = $request->query('cid');
        $row = is_string($cid) && preg_match('/^[A-Za-z0-9-]{8,64}$/', $cid) ? ChatLog::find($cid) : null;
        if (! $row) {
            return response()->json(['live' => false, 'agent' => null, 'count' => 0, 'messages' => []])->header('Cache-Control', 'no-store');
        }
        $live = ChatLog::isLive($row);
        $messages = array_values(array_filter(ChatLog::since($row, (int) $request->query('since', 0)), fn ($m) => in_array($m['role'], ['agent', 'note'], true) && empty($m['react'])));

        return response()->json([
            'live' => $live,
            'agent' => $live ? $row->agent : null,
            'count' => count(ChatLog::messages($row)),
            'messages' => $messages,
        ])->header('Cache-Control', 'no-store');
    }

    /** POST /chat/react — the visitor put a reaction emoji on (or took it off) a Buckny or staff message. */
    public function react(Request $request): JsonResponse
    {
        abort_unless(Chatbot::available(), 404);
        $row = ChatLog::find(ChatLog::chatId($request->input('cid')));
        if (! $row) {
            return response()->json(['error' => 'Chat not found.'], 404);
        }
        $emoji = is_string($request->input('emoji')) ? $request->input('emoji') : '';
        if ($emoji !== '' && ! in_array($emoji, ChatLog::REACTIONS, true)) {
            return response()->json(['error' => 'Unknown reaction.'], 422);
        }
        $text = is_string($request->input('text')) ? $request->input('text') : '';

        return response()->json(['count' => ChatLog::addReaction($row, $emoji, $text)]);
    }

    private function toStaff(Request $request, object $row, mixed $text): JsonResponse
    {
        $text = is_string($text) ? trim($text) : '';
        if ($text === '' || mb_strlen($text) > Chatbot::MAX_USER_CHARS) {
            return response()->json(['error' => $text === '' ? 'Please type a message.' : 'Please keep your message under '.Chatbot::MAX_USER_CHARS.' characters.'], 422);
        }
        $count = ChatLog::addVisitorMessage($row, $text);

        return response()->json(['live' => true, 'agent' => $row->agent, 'count' => $count]);
    }
}
