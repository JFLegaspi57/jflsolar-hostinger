<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Plan requests from the SLD & Block Diagram page: a member's answers, photos, logo,
 * payment reference and the three sheets (PV-1 to PV-3) drawn from the answers.
 * Files live in storage/app/sld/<id>/ (never public); staff open them in Admin → Plan requests.
 */
final class SldRequests
{
    private const TABLE = 'sld_requests';

    private const TABLE_KEY = 'sld-requests-table-v1';

    public const PRICE = 5000;

    /** Launch offer: half price for the first 100 plan sets (cancelled requests don't count). */
    public const LAUNCH_PRICE = 2500;

    public const LAUNCH_SLOTS = 100;

    /** Launch-offer plan sets JF made outside the online form (they use up slots too). */
    public const LAUNCH_USED_OFFLINE = 2;

    public static function launchUsed(): int
    {
        try {
            self::ensureTable();

            return self::LAUNCH_USED_OFFLINE + DB::table(self::TABLE)->where('plan_type', 'standard')->where('status', '!=', 'cancelled')->count();
        } catch (\Throwable) {
            return self::LAUNCH_USED_OFFLINE;
        }
    }

    public static function slotsLeft(): int
    {
        return max(0, self::LAUNCH_SLOTS - self::launchUsed());
    }

    /** Price of a new plan set right now. */
    public static function price(): int
    {
        return self::slotsLeft() > 0 ? self::LAUNCH_PRICE : self::PRICE;
    }

    /** Price the member was asked to pay for a saved request. */
    public static function priceOf(object $r): int
    {
        $d = json_decode((string) ($r->data ?? ''), true);

        return (int) (is_array($d) && ! empty($d['_price']) ? $d['_price'] : self::PRICE);
    }

    public static function peso(int $n): string
    {
        return '₱'.number_format($n);
    }

    public const STATUSES = ['new' => 'New', 'paid' => 'Payment confirmed', 'drawing' => 'Drawing', 'sent' => 'Plans sent', 'cancelled' => 'Cancelled'];

    public static function ensureTable(): void
    {
        if (Cache::get(self::TABLE_KEY)) {
            return;
        }
        if (! Schema::hasTable(self::TABLE)) {
            Schema::create(self::TABLE, function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('member_id')->index();
                $t->string('plan_type', 10);
                $t->string('owner', 100);
                $t->string('location', 120)->nullable();
                $t->string('system', 120)->nullable();
                $t->longText('data');
                $t->text('summary')->nullable();
                $t->string('pay_method', 20)->nullable();
                $t->string('pay_ref', 60)->nullable();
                $t->text('files')->nullable();
                $t->string('status', 12)->default('new')->index();
                $t->text('staff_notes')->nullable();
                $t->timestamps();
            });
        }
        Cache::forever(self::TABLE_KEY, true);
    }

    public static function dir(int $id): string
    {
        return storage_path('app/sld/'.$id);
    }

    public static function reference(object $r): string
    {
        return 'JFL-PLAN-'.str_pad((string) $r->id, 5, '0', STR_PAD_LEFT);
    }

    /** @param array<string, mixed> $data @param array<int, array{0: string, 1: UploadedFile|string}> $files [label, file or svg text] */
    public static function create(int $memberId, string $planType, array $data, array $summary, string $payMethod, string $payRef, array $files): object
    {
        self::ensureTable();
        $sys = trim(($summary[0][1] ?? '').' · '.($data['type'] ?? ''), ' ·');
        $id = DB::table(self::TABLE)->insertGetId([
            'member_id' => $memberId, 'plan_type' => $planType,
            'owner' => mb_substr(trim((string) ($data['owner'] ?? '')), 0, 100),
            'location' => mb_substr(trim((string) ($data['location'] ?? '')), 0, 120),
            'system' => mb_substr($sys, 0, 120),
            'data' => json_encode($data, JSON_UNESCAPED_UNICODE), 'summary' => json_encode($summary, JSON_UNESCAPED_UNICODE),
            'pay_method' => $payMethod ?: null, 'pay_ref' => $payRef ?: null,
            'status' => 'new', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $dir = self::dir($id);
        @mkdir($dir, 0775, true);
        $saved = [];
        foreach ($files as $i => [$label, $file]) {
            if ($file instanceof UploadedFile) {
                $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
                $ext = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'heic', 'pdf'], true) ? $ext : 'bin';
                $name = sprintf('%02d-%s.%s', $i + 1, $label, $ext);
                $file->move($dir, $name);
            } else {
                $name = sprintf('%02d-%s.svg', $i + 1, $label);
                file_put_contents($dir.'/'.$name, (string) $file);
            }
            $saved[] = $name;
        }
        DB::table(self::TABLE)->where('id', $id)->update(['files' => json_encode($saved)]);

        return self::find($id);
    }

    public static function find(int $id): ?object
    {
        self::ensureTable();

        return DB::table(self::TABLE)->where('id', $id)->first();
    }

    public static function all(): Collection
    {
        self::ensureTable();

        return DB::table(self::TABLE)->orderByDesc('id')->limit(500)->get();
    }

    public static function newCount(): int
    {
        return Schema::hasTable(self::TABLE) ? (int) DB::table(self::TABLE)->where('status', 'new')->count() : 0;
    }

    public static function update(int $id, string $status, string $notes): void
    {
        DB::table(self::TABLE)->where('id', $id)->update(['status' => array_key_exists($status, self::STATUSES) ? $status : 'new', 'staff_notes' => mb_substr($notes, 0, 4000), 'updated_at' => now()]);
    }
}
