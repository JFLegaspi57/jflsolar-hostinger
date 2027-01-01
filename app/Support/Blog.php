<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\MediaAsset;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * JF Legaspi's blog: posts written and published by staff in Admin → Blog,
 * shown at /blog and linked from the founder section of the About page.
 * On Hostinger the table is created on first use (no migrations there).
 */
final class Blog
{
    private const TABLES_KEY = 'blog-tables-v7'; // v2: author column; v3: reactions and comments; v4: photo framing; v5: date range label; v6: Filipino version; v7: members-only posts

    public const AUTHOR = 'JF Legaspi';

    public static function hasTables(): bool
    {
        return Schema::hasTable('blog_posts') && Schema::hasColumn('blog_posts', 'author') && Schema::hasColumn('media_assets', 'blog_post_id')
            && Schema::hasTable('blog_reactions') && Schema::hasTable('blog_comments') && Schema::hasColumn('media_assets', 'focus_y')
            && Schema::hasColumn('blog_posts', 'date_label') && Schema::hasColumn('blog_posts', 'body_tl');
    }

    public static function ensureTables(): void
    {
        if (Cache::get(self::TABLES_KEY)) {
            return;
        }
        try {
            if (! Schema::hasTable('blog_posts')) {
                Schema::create('blog_posts', function (Blueprint $t) {
                    $t->uuid('id')->primary();
                    $t->string('slug', 80)->unique();
                    $t->string('title', 160);
                    $t->string('excerpt', 300)->default('');
                    $t->text('body');
                    $t->string('status', 10)->default('draft');
                    $t->timestamp('published_at')->nullable();
                    $t->boolean('featured')->default(false);
                    $t->integer('sort_order')->default(0);
                    $t->boolean('is_sample')->default(false);
                    $t->unsignedInteger('lock_version')->default(0);
                    $t->timestamps();
                    $t->index(['status', 'published_at']);
                });
            }
            if (! Schema::hasColumn('blog_posts', 'author')) {
                Schema::table('blog_posts', function (Blueprint $t) {
                    $t->string('author', 80)->nullable(); // blank = JF Legaspi
                });
            }
            if (! Schema::hasColumn('blog_posts', 'body_tl')) {
                Schema::table('blog_posts', function (Blueprint $t) {
                    // Filipino (Tagalog) version of the post, shown at /blog/{slug}/tagalog. Blank = from resources/blog-tl/{slug}.txt, if any.
                    $t->string('title_tl', 160)->nullable();
                    $t->string('excerpt_tl', 300)->nullable();
                    $t->text('body_tl')->nullable();
                });
            }
            if (! Schema::hasColumn('blog_posts', 'date_label')) {
                Schema::table('blog_posts', function (Blueprint $t) {
                    $t->string('date_label', 60)->nullable(); // e.g. "10–14 November 2026" for an event over several days
                });
            }
            if (! Schema::hasColumn('blog_posts', 'members_only')) {
                Schema::table('blog_posts', function (Blueprint $t) {
                    $t->boolean('members_only')->default(false); // true = visitors see only the opening and a sign-up invitation
                });
            }
            if (! Schema::hasTable('blog_reactions')) {
                Schema::create('blog_reactions', function (Blueprint $t) {
                    $t->id();
                    $t->uuid('blog_post_id')->index();
                    $t->unsignedBigInteger('member_id');
                    $t->string('reaction', 20);
                    $t->timestamps();
                    $t->unique(['blog_post_id', 'member_id']);
                });
            }
            if (! Schema::hasTable('blog_comments')) {
                Schema::create('blog_comments', function (Blueprint $t) {
                    $t->id();
                    $t->uuid('blog_post_id')->index();
                    $t->unsignedBigInteger('member_id')->index();
                    $t->string('author_name', 100);
                    $t->text('body');
                    $t->string('status', 10)->default('review')->index(); // published | review | hidden
                    $t->string('check_note', 120)->nullable();             // why it was published or held
                    $t->timestamps();
                });
            }
            if (! Schema::hasColumn('media_assets', 'focus_y')) {
                Schema::table('media_assets', function (Blueprint $t) {
                    $t->unsignedTinyInteger('focus_y')->nullable(); // banner framing: where the faces are, % from the top
                });
            }
            if (! Schema::hasColumn('media_assets', 'blog_post_id')) {
                Schema::table('media_assets', function (Blueprint $t) {
                    $t->uuid('blog_post_id')->nullable()->index();
                });
            }
        } catch (\Throwable $e) {
            if (! self::hasTables()) {
                throw $e;
            }
        }
        Cache::forever(self::TABLES_KEY, true);
    }

    public static function forgetTables(): void
    {
        Cache::forget(self::TABLES_KEY);
    }

    /** Published posts, newest first, each with ->cover and ->photos. */
    public static function published(): Collection
    {
        self::ensureTables();
        $posts = BlogPost::query()->where('status', 'published')
            ->when(Site::isProduction(), fn ($q) => $q->where('is_sample', false))
            ->orderByDesc('published_at')->orderByDesc('created_at')->get();
        // Newest first by the date the visitor SEES (the date label, e.g. "14 December 2026" or "10–14 November 2026",
        // when one is set), so a post published later but dated earlier does not jump ahead of a newer story.
        $posts = $posts->sortByDesc(fn (BlogPost $p) => self::sortDate($p).'|'.str_pad((string) (($p->published_at ?? $p->created_at)?->getTimestamp() ?? 0), 12, '0', STR_PAD_LEFT))->values();

        return self::withImages($posts);
    }

    public static function find(string $slug): ?BlogPost
    {
        return self::published()->firstWhere('slug', $slug);
    }

    /** A post that is not published yet (draft), for signed-in staff to preview at its own address. */
    /** Drafts not yet published, the next planned date first, each with ->cover and ->photos (staff only). */
    public static function drafts(): Collection
    {
        self::ensureTables();
        $posts = BlogPost::query()->where('status', 'draft')->orderByRaw('published_at is null')->orderBy('published_at')->orderBy('created_at')->get();

        return self::withImages($posts);
    }

    /** Scheduled drafts (with a planned date, not samples on the live site), the next one first, for the public "Upcoming posts" list. */
    public static function upcoming(): Collection
    {
        return self::drafts()->filter(fn (BlogPost $p) => $p->published_at !== null && ! (Site::isProduction() && $p->is_sample))->values();
    }

    public static function findUnpublished(string $slug): ?BlogPost
    {
        self::ensureTables();
        $post = BlogPost::query()->where('slug', $slug)->where('status', 'draft')->first();

        return $post ? self::withImages(collect([$post]))->first() : null;
    }

    private static function withImages(Collection $posts): Collection
    {
        $images = $posts->isEmpty() ? collect() : MediaAsset::query()->whereIn('blog_post_id', $posts->pluck('id'))->where('kind', 'image')
            ->orderBy('sort_order')->orderBy('created_at')->get()->groupBy('blog_post_id');
        foreach ($posts as $p) {
            // "Cover title card" pictures are list thumbnails only (upcoming posts): never in the post or its banner.
            [$cards, $photos] = $images->get($p->id, collect())->partition(fn ($m) => str_starts_with((string) $m->caption, 'Cover title card'));
            $p->photos = $photos->values();
            $p->cover = $p->photos->firstWhere('is_cover', true) ?? $p->photos->first();
            $p->thumb = $cards->first() ?? $p->cover;
        }

        return $posts;
    }

    /** Name shown in the post's byline (JF Legaspi unless another author is set). */
    public static function author(BlogPost $p): string
    {
        return trim((string) $p->author) ?: self::AUTHOR;
    }

    /**
     * Photos never used as the random /blog banner: step-by-step posters and other pictures of text
     * (e.g. the GoodWe battery production line steps), matched on their description (alt text).
     */
    public const BANNER_EXCLUDE = ['/\bposters?\b/i', '/step[- ]by[- ]step/i'];

    /**
     * The photos the random /blog banner picks from: one picture per published post — its cover, or the
     * post's first usable photo when the cover is too small or a poster (JF: each blog's picture only).
     * Posts with no usable photo are left out.
     */
    public static function bannerPhotos(\Illuminate\Support\Collection $posts): \Illuminate\Support\Collection
    {
        return $posts->map(function ($p) {
            if ($p->cover && self::bannerPhoto($p->cover)) {
                return $p->cover;
            }

            return collect($p->photos)->first(fn ($m) => self::bannerPhoto($m));
        })->filter()->values();
    }

    /** A photo that may be picked for the random /blog banner. */
    public static function bannerPhoto(\App\Models\MediaAsset $m): bool
    {
        if ((int) $m->width < self::BANNER_MIN_WIDTH) {
            return false;
        }
        foreach (self::BANNER_EXCLUDE as $re) {
            if (preg_match($re, (string) $m->alt)) {
                return false;
            }
        }

        return true;
    }

    /** Smallest photo width used for the blog page banner (smaller photos look blurry that large). */
    public const BANNER_MIN_WIDTH = 900;

    /** Choices for a photo's banner framing in the admin: % from the top where the faces are. */
    public const FOCUS_CHOICES = [0, 5, 10, 15, 20, 25, 30, 35, 40, 45, 50, 55, 60, 65, 70];

    /**
     * CSS object-position for a cropped blog photo (banners and list thumbnails), so faces stay in view.
     * Uses the framing set in the admin; otherwise tall photos keep the top and others sit a little above the middle.
     */
    public static function focus(\App\Models\MediaAsset $m): string
    {
        if ($m->focus_y !== null) {
            return '50% '.(int) $m->focus_y.'%';
        }

        return $m->height > $m->width * 1.15 ? '50% 3%' : '50% 30%';
    }

    /** Date shown on a post, e.g. "12 November 2026", or its own label such as "10–14 November 2026". */
    /** The shown date as Y-m-d for ordering: the last date in the label (the end of a range), else the published date. */
    private static function sortDate(BlogPost $p): string
    {
        $label = trim((string) $p->date_label);
        if ($label !== '' && preg_match_all('/(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})/', str_replace(['–', '—'], ' ', $label), $m, PREG_SET_ORDER)) {
            $last = end($m);
            $d = \DateTime::createFromFormat('!j F Y', $last[1].' '.$last[2].' '.$last[3]);
            if ($d) {
                return $d->format('Y-m-d');
            }
        }

        return ($p->published_at ?? $p->created_at)?->timezone('Asia/Manila')->format('Y-m-d') ?? '0000-00-00';
    }

    public static function date(BlogPost $p): string
    {
        if (($label = trim((string) $p->date_label)) !== '') {
            return $label;
        }

        return ($p->published_at ?? $p->created_at)->timezone('Asia/Manila')->format('j F Y');
    }

    private const MONTHS_TL = ['January' => 'Enero', 'February' => 'Pebrero', 'March' => 'Marso', 'April' => 'Abril', 'May' => 'Mayo', 'June' => 'Hunyo',
        'July' => 'Hulyo', 'August' => 'Agosto', 'September' => 'Setyembre', 'October' => 'Oktubre', 'November' => 'Nobyembre', 'December' => 'Disyembre'];

    /** The post's date in Filipino, e.g. "12 Nobyembre 2026" or "10–14 Nobyembre 2026". */
    public static function dateTl(BlogPost $p): string
    {
        return strtr(self::date($p), self::MONTHS_TL);
    }

    /**
     * Filipino version of a post: ['title', 'excerpt', 'body'], or null when there is none.
     * What staff enter in Admin wins; otherwise resources/blog-tl/{slug}.txt (line 1 title, line 2 excerpt, then the post).
     */
    public static function tagalog(BlogPost $p): ?array
    {
        if (trim((string) $p->body_tl) !== '') {
            return ['title' => trim((string) $p->title_tl) ?: $p->title, 'excerpt' => trim((string) $p->excerpt_tl), 'body' => (string) $p->body_tl];
        }
        $file = resource_path('blog-tl/'.$p->slug.'.txt');
        if (! preg_match('/^[a-z0-9-]+$/D', (string) $p->slug) || ! is_file($file)) {
            return null;
        }
        $lines = preg_split('/\R/', trim((string) file_get_contents($file)), 3);
        if (count($lines) < 3) {
            return null;
        }

        return ['title' => trim($lines[0]), 'excerpt' => trim($lines[1]), 'body' => trim($lines[2])];
    }
}
