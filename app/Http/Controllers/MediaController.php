<?php

namespace App\Http\Controllers;

use App\Models\MediaAsset;
use App\Support\MediaStore;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    /**
     * Public media: only while the owning item is public. Every upload or replacement gets a new
     * storage key (a new address), so a file never changes at its address: browsers and the
     * Hostinger CDN may keep it for a year without asking again. A file whose item is later
     * unpublished stays in caches only for people who already had it; it is no longer linked.
     */
    public function public(string $path): BinaryFileResponse
    {
        // A "not found" must never be kept by the CDN: during a deploy a picture can be missing for a moment,
        // and a cached 404 would leave it blank on the website for a long time afterwards.
        try {
            [$asset, $file, $type] = $this->resolve($path);
            abort_unless(MediaStore::isPublic($asset), 404);

            return $this->send($asset, $file, $type, self::PUBLIC_CACHE);
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw new \Symfony\Component\HttpKernel\Exception\HttpException($e->getStatusCode(), $e->getMessage(), $e, ['Cache-Control' => 'no-store, max-age=0']);
        }
    }

    /**
     * Link-preview (share) picture of a public image, as a JPEG on a white background: Facebook, Messenger,
     * Viber and WhatsApp all show JPEG previews (not every app shows WebP). Made once from the 1280px
     * WebP and kept next to it as share.jpg; if this server cannot convert, it sends the WebP instead.
     */
    public function share(string $key): Response
    {
        $asset = MediaAsset::query()->where('storage_key', $key)->where('kind', 'image')->first() ?? abort(404);
        abort_unless(MediaStore::isPublic($asset), 404);
        $jpg = MediaStore::path($key, 'share.jpg');
        if (! is_file($jpg)) {
            $src = MediaStore::path($key, $asset->bestWidth(1200).'.webp');
            abort_unless(is_file($src), 404);
            $im = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($src) : false;
            if (! $im) {
                return redirect($asset->url($asset->bestWidth(1200)));
            }
            $out = imagecreatetruecolor(imagesx($im), imagesy($im));
            imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
            imagecopy($out, $im, 0, 0, 0, 0, imagesx($im), imagesy($im));
            if (! @imagejpeg($out, $jpg, 86)) {
                return redirect($asset->url($asset->bestWidth(1200)));
            }
        }

        return response()->file($jpg, ['Content-Type' => 'image/jpeg', 'Cache-Control' => self::PUBLIC_CACHE, 'X-Content-Type-Options' => 'nosniff']);
    }

    public const PUBLIC_CACHE = 'public, max-age=31536000, s-maxage=31536000, immutable';

    /** Staff media (drafts included). Route is behind the admin middleware. */
    public function admin(string $path): BinaryFileResponse
    {
        [$asset, $file, $type] = $this->resolve($path);

        return $this->send($asset, $file, $type, 'private, no-store');
    }

    private function resolve(string $path): array
    {
        $parsed = MediaStore::parse($path) ?? abort(404);
        [$key, $file, $type] = $parsed;
        $asset = MediaAsset::query()->where('storage_key', $key)->first() ?? abort(404);
        abort_unless(in_array($file, $asset->files(), true), 404);

        return [$asset, $file, $type];
    }

    private function send(MediaAsset $asset, string $file, string $type, string $cache): BinaryFileResponse
    {
        $full = MediaStore::path($asset->storage_key, $file);
        abort_unless(is_file($full), 404);
        $headers = ['Content-Type' => $type, 'Cache-Control' => $cache, 'X-Content-Type-Options' => 'nosniff'];
        if ($type === 'application/pdf') {
            $name = preg_replace('/[^A-Za-z0-9._-]+/', '-', $asset->file_name ?: 'datasheet.pdf');
            $headers['Content-Disposition'] = 'inline; filename="'.$name.'"';
        }

        return response()->file($full, $headers);
    }
}
