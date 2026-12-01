<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Staff document templates (quotations, statements of account, …) kept for reference in the admin.
 *
 * Stored as plain files outside the web root, with no database table (so no upgrade SQL):
 *   storage/app/templates/<uuid>/meta.json   {title, notes, files: [{name, stored, bytes}], by, at}
 *   storage/app/templates/<uuid>/<n>.<ext>   the uploaded files, renamed to their position
 * Only staff can list or download them; files are always sent as downloads, never rendered.
 */
final class DocTemplates
{
    public const EXTENSIONS = ['pdf', 'html', 'htm', 'docx', 'xlsx', 'pptx', 'png', 'jpg', 'jpeg', 'txt', 'csv'];

    public const MAX_FILES = 5;

    public const MAX_BYTES = 10 * 1024 * 1024;

    private const UUID = '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/';

    public static function root(): string
    {
        return storage_path('app/templates');
    }

    /** All templates, newest first. */
    public static function all(): array
    {
        $out = [];
        foreach (glob(self::root().'/*/meta.json') ?: [] as $file) {
            $t = self::read(basename(dirname($file)));
            if ($t) {
                $out[] = $t;
            }
        }
        usort($out, fn ($a, $b) => strcmp($b['at'], $a['at']));

        return $out;
    }

    public static function find(string $id): ?array
    {
        return preg_match(self::UUID, $id) ? self::read($id) : null;
    }

    /** Checks an upload; returns an error message or null. */
    public static function check(string $title, array $files): ?string
    {
        if (trim($title) === '' || mb_strlen($title) > 150) {
            return 'Enter a title (up to 150 characters).';
        }
        $files = array_values(array_filter($files));
        if ($files === []) {
            return 'Choose at least one file.';
        }
        if (count($files) > self::MAX_FILES) {
            return 'Upload up to '.self::MAX_FILES.' files at a time.';
        }
        foreach ($files as $f) {
            if (! $f instanceof UploadedFile || ! $f->isValid() || $f->getSize() === 0) {
                return 'One of the files could not be uploaded. Please try again.';
            }
            if ($f->getSize() > self::MAX_BYTES) {
                return '“'.$f->getClientOriginalName().'” is larger than 10 MB.';
            }
            if (! in_array(self::ext($f->getClientOriginalName()), self::EXTENSIONS, true)) {
                return '“'.$f->getClientOriginalName().'” is not an allowed file type (PDF, HTML, Word, Excel, PowerPoint, PNG, JPG, TXT or CSV).';
            }
        }

        return null;
    }

    /** Stores a checked upload; returns the new template, or null if it could not be written. */
    public static function create(string $title, string $notes, array $files, string $by): ?array
    {
        $id = (string) Str::uuid();
        $dir = self::root().'/'.$id;
        if (! @mkdir($dir, 0775, true)) {
            return null;
        }
        $list = [];
        foreach (array_values(array_filter($files)) as $n => $f) {
            $ext = self::ext($f->getClientOriginalName());
            $stored = ($n + 1).'.'.$ext;
            $bytes = (int) $f->getSize();
            if (! $f->move($dir, $stored)) {
                self::delete($id);

                return null;
            }
            $list[] = ['name' => mb_substr(self::cleanName($f->getClientOriginalName()), 0, 200), 'stored' => $stored, 'bytes' => $bytes];
        }
        $meta = ['id' => $id, 'title' => trim($title), 'notes' => trim($notes), 'files' => $list, 'by' => $by, 'at' => now()->toIso8601String()];
        if (file_put_contents($dir.'/meta.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) === false) {
            self::delete($id);

            return null;
        }

        return $meta;
    }

    public static function delete(string $id): void
    {
        if (! preg_match(self::UUID, $id)) {
            return;
        }
        $dir = self::root().'/'.$id;
        foreach (glob($dir.'/*') ?: [] as $f) {
            @unlink($f);
        }
        @rmdir($dir);
    }

    /** Absolute path of a template's n-th file (1-based), or null. */
    public static function filePath(array $t, int $n): ?string
    {
        $f = $t['files'][$n - 1] ?? null;
        if (! $f || ! preg_match('/^\d+\.[a-z]+$/', $f['stored'])) {
            return null;
        }
        $path = self::root().'/'.$t['id'].'/'.$f['stored'];

        return is_file($path) ? $path : null;
    }

    private static function read(string $id): ?array
    {
        $raw = @file_get_contents(self::root().'/'.$id.'/meta.json');
        $t = $raw ? json_decode($raw, true) : null;

        return is_array($t) && ($t['id'] ?? null) === $id && is_array($t['files'] ?? null) ? $t : null;
    }

    private static function ext(string $name): string
    {
        return strtolower(pathinfo($name, PATHINFO_EXTENSION));
    }

    private static function cleanName(string $name): string
    {
        $name = preg_replace('/[\x00-\x1F\x7F\/\\\\]+/u', ' ', $name) ?? 'file';

        return trim($name) !== '' ? trim($name) : 'file';
    }
}
