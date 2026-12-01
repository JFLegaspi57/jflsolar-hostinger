<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Buckny's conversations with visitors, for staff to review in Admin → Buckny chats.
 *
 * One row per chat (the browser sends a random chat id; "Start a new chat" makes a new one).
 * The whole transcript is saved after each answer. No IP address is stored: visitors are
 * grouped by a keyed hash of their IP so staff can tell chats from the same person apart.
 * Chats older than KEEP_DAYS are deleted automatically (also stated in the privacy policy).
 */
final class ChatLog
{
    public const KEEP_DAYS = 90;

    /** A staff member's takeover lapses after this many minutes without a staff reply, and Buckny answers again. */
    public const LIVE_MINUTES = 15;

    /** Reactions a visitor can put on a Buckny or staff message (saved as a note staff can see). */
    public const REACTIONS = ['👍', '❤️', '😂', '😮', '😢', '🙏'];

    private const TABLE = 'chat_conversations';

    /** Created on first use (Hostinger does not run migrations). */
    public static function ensureTable(): void
    {
        if (\Illuminate\Support\Facades\Cache::get('chat-log-table-v3')) {
            return;
        }
        if (! Schema::hasTable(self::TABLE)) {
            Schema::create(self::TABLE, function (Blueprint $t) {
                $t->id();
                $t->string('cid', 64)->unique();
                $t->string('visitor', 16)->index();
                $t->string('page', 200)->nullable();
                $t->string('lang', 5)->default('en');
                $t->string('device', 10)->nullable();
                $t->longText('messages');
                $t->unsignedInteger('questions')->default(0);
                $t->boolean('callback')->default(false);
                $t->timestamp('last_at')->index();
                $t->timestamps();
            });
        }
        // When staff last opened the chat: newer messages make it "new" again (Admin badge and pop-up).
        if (! Schema::hasColumn(self::TABLE, 'seen_at')) {
            Schema::table(self::TABLE, fn (Blueprint $t) => $t->timestamp('seen_at')->nullable());
            // Chats from before this was added count as read, except the last 24 hours.
            DB::table(self::TABLE)->where('last_at', '<', now()->subDay())->update(['seen_at' => DB::raw('last_at')]);
        }
        // Live chat: the staff member who took the chat over, and when they last wrote.
        if (! Schema::hasColumn(self::TABLE, 'agent')) {
            Schema::table(self::TABLE, function (Blueprint $t) {
                $t->string('agent', 80)->nullable();
                $t->timestamp('agent_at')->nullable();
            });
        }
        \Illuminate\Support\Facades\Cache::forever('chat-log-table-v3', true);
    }

    /** Chats staff haven't opened yet, or with new messages since they did. */
    public static function unseen(): \Illuminate\Database\Query\Builder
    {
        return self::query()->where(fn ($w) => $w->whereNull('seen_at')->orWhereColumn('last_at', '>', 'seen_at'));
    }

    public static function newCount(): int
    {
        try {
            return self::unseen()->count();
        } catch (\Throwable) {
            return 0;
        }
    }

    public static function isNew(object $row): bool
    {
        return ! $row->seen_at || (string) $row->last_at > (string) $row->seen_at;
    }

    public static function markSeen(?int $id = null): void
    {
        $q = self::query();
        if ($id) {
            $q->where('id', $id);
        }
        $q->update(['seen_at' => now()]);
    }

    /** A chat id from the browser, or a fresh one when it is missing or malformed. */
    public static function chatId(mixed $cid): string
    {
        return is_string($cid) && preg_match('/^[A-Za-z0-9-]{8,64}$/', $cid) ? $cid : bin2hex(random_bytes(16));
    }

    /**
     * Save the chat so far plus Buckny's latest answer. Never breaks the chat itself.
     *
     * @param  list<array{role: string, content: string}>  $messages
     */
    public static function record(string $cid, array $messages, string $reply, bool $callback, string $ip, ?string $page, string $lang, ?string $userAgent): void
    {
        try {
            self::ensureTable();
            $now = now();
            $page = is_string($page) && str_starts_with($page, '/') ? mb_substr($page, 0, 200) : null;
            $row = DB::table(self::TABLE)->where('cid', $cid)->first();
            // The saved chat is the full record (the browser sends only the latest messages of a long
            // chat, and live-chat messages with staff are only on the server): add the new question to it.
            if ($row) {
                $messages = array_merge(self::messages($row), [end($messages)]);
            }
            $messages[] = ['role' => 'assistant', 'content' => $reply];
            $data = [
                'visitor' => substr(hash_hmac('sha256', $ip, (string) config('app.key')), 0, 16),
                'lang' => self::detectLang($messages, $lang),
                'device' => self::device($userAgent),
                'messages' => json_encode(array_values($messages), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
                'questions' => count(array_filter($messages, fn ($m) => $m['role'] === 'user')),
                'callback' => $callback || ($row->callback ?? false),
                'last_at' => $now,
                'updated_at' => $now,
            ];
            if ($row) {
                DB::table(self::TABLE)->where('id', $row->id)->update($data);
            } else {
                DB::table(self::TABLE)->insert($data + ['cid' => $cid, 'page' => $page, 'created_at' => $now]);
            }
            if (random_int(1, 50) === 1) {
                self::prune();
            }
        } catch (\Throwable $e) {
            Log::warning('Chat log not saved: '.$e->getMessage());
        }
    }

    /** The saved chat for a browser chat id, if any. */
    public static function find(string $cid): ?object
    {
        try {
            return self::query()->where('cid', $cid)->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /** True while a staff member has taken the chat over (and wrote in the last LIVE_MINUTES). */
    public static function isLive(object $row): bool
    {
        return ! empty($row->agent) && $row->agent_at && \Illuminate\Support\Carbon::parse($row->agent_at)->gt(now()->subMinutes(self::LIVE_MINUTES));
    }

    /** First name shown to the visitor, e.g. "JF" for "JF Legaspi". */
    public static function agentName(string $staffName): string
    {
        $first = trim((string) strtok(trim($staffName), ' '));

        return mb_substr($first !== '' ? $first : 'JFL Solar', 0, 40);
    }

    /** Live chat: the visitor's message while staff are chatting (no Buckny answer). */
    public static function addVisitorMessage(object $row, string $text): int
    {
        return self::add($row, ['role' => 'user', 'content' => $text], true);
    }

    /** The visitor reacted to (or took back a reaction on) one of Buckny's or staff's messages. */
    public static function addReaction(object $row, string $emoji, string $quote): int
    {
        $quote = trim((string) preg_replace('/\s+/u', ' ', mb_scrub($quote, 'UTF-8')));
        $quote = mb_strlen($quote) > 80 ? rtrim(mb_substr($quote, 0, 80)).'…' : $quote;
        $content = $emoji !== '' ? 'Visitor reacted '.$emoji.' to “'.$quote.'”' : 'Visitor removed their reaction to “'.$quote.'”';

        return self::add($row, ['role' => 'note', 'react' => true, 'content' => $content], true);
    }

    public static function takeOver(object $row, string $agent): void
    {
        self::add($row, ['role' => 'note', 'content' => $agent.' from JFL Solar joined the chat.'], false, ['agent' => $agent, 'agent_at' => now()]);
    }

    public static function addAgentMessage(object $row, string $agent, string $text): void
    {
        self::add($row, ['role' => 'agent', 'name' => $agent, 'content' => $text], false, ['agent' => $agent, 'agent_at' => now()]);
    }

    /** Hand the chat back to Buckny (by staff, or automatically when the takeover has lapsed). */
    public static function release(object $row): void
    {
        $who = $row->agent ? $row->agent.' left the chat. ' : '';
        self::add($row, ['role' => 'note', 'content' => $who.'Buckny is back to help you.'], false, ['agent' => null, 'agent_at' => null]);
    }

    /**
     * Messages from position $since on, each with its position, for the live chat to pick up.
     *
     * @return list<array{i: int, role: string, content: string, name?: string}>
     */
    public static function since(object $row, int $since): array
    {
        $out = [];
        foreach (self::messages($row) as $i => $m) {
            if ($i >= max(0, $since)) {
                $out[] = ['i' => $i, 'role' => $m['role'], 'content' => (string) $m['content']] + (isset($m['name']) ? ['name' => (string) $m['name']] : []) + (empty($m['react']) ? [] : ['react' => true]);
            }
        }

        return array_slice($out, 0, 100);
    }

    /** Append one message to the saved chat and return how many messages it now has. */
    private static function add(object $row, array $message, bool $fromVisitor, array $extra = []): int
    {
        $fresh = self::query()->where('id', $row->id)->first() ?? $row;
        $messages = self::messages($fresh);
        $messages[] = $message + ['at' => now()->toIso8601String()];
        $data = $extra + [
            'messages' => json_encode(array_values($messages), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE),
            'questions' => count(array_filter($messages, fn ($m) => $m['role'] === 'user')),
            'updated_at' => now(),
        ];
        // Only the visitor's messages make a chat "new" for staff; staff's own replies count as read.
        $data[$fromVisitor ? 'last_at' : 'seen_at'] = now();
        self::query()->where('id', $row->id)->update($data);

        return count($messages);
    }

    public static function prune(): int
    {
        self::ensureTable();

        return DB::table(self::TABLE)->where('last_at', '<', now()->subDays(self::KEEP_DAYS))->delete();
    }

    public static function query(): \Illuminate\Database\Query\Builder
    {
        self::ensureTable();

        return DB::table(self::TABLE);
    }

    /** @return list<array{role: string, content: string}> */
    public static function messages(object $row): array
    {
        $list = json_decode((string) $row->messages, true);

        return is_array($list) ? array_values(array_filter($list, fn ($m) => is_array($m) && isset($m['role'], $m['content']))) : [];
    }

    public static function firstQuestion(object $row): string
    {
        foreach (self::messages($row) as $m) {
            if ($m['role'] === 'user') {
                return (string) $m['content'];
            }
        }

        return '';
    }

    public static function todayCount(): int
    {
        try {
            return self::query()->where('created_at', '>=', now('Asia/Manila')->startOfDay()->utc())->count();
        } catch (\Throwable) {
            return 0;
        }
    }

    /** "fil" once the visitor writes in Filipino, else the site language. */
    private static function detectLang(array $messages, string $lang): string
    {
        $words = '/\b(ako|ang|ng|mga|po|opo|magkano|paano|ano|ba|naman|kung|ito|yung|sa|na|at|hindi|gusto|pwede|puwede|salamat|meron|wala|tayo|kayo|namin|ninyo)\b/iu';
        foreach ($messages as $m) {
            if ($m['role'] === 'user' && preg_match_all($words, (string) $m['content']) >= 2) {
                return 'fil';
            }
        }

        return $lang === 'fil' ? 'fil' : 'en';
    }

    private static function device(?string $ua): ?string
    {
        if (! $ua) {
            return null;
        }

        return preg_match('/iPad|Tablet/i', $ua) ? 'Tablet' : (preg_match('/Mobi|Android|iPhone/i', $ua) ? 'Mobile' : 'Computer');
    }
}
