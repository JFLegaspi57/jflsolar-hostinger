<?php

namespace App\Support;

/**
 * Turns a blog line that is only a link to a Facebook video/reel or a YouTube video
 * ("🎥 [Watch the video](https://www.facebook.com/reel/123)") into an embeddable player.
 * Only these two hosts are allowed; anything else stays a normal paragraph.
 */
final class VideoEmbed
{
    /** @return array{src: string, vertical: bool, title: string}|null */
    public static function fromLine(string $line): ?array
    {
        if (! preg_match('/^[^\[\]()]{0,8}\[([^\]\n]{1,120})\]\((https:\/\/[^\s)]{1,500})\)\s*$/u', trim($line), $m)) {
            return null;
        }

        return self::fromUrl($m[2], $m[1]);
    }

    /** @return array{src: string, vertical: bool, title: string}|null */
    public static function fromUrl(string $url, string $title = 'Video'): ?array
    {
        $parts = parse_url($url);
        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';
        if (($parts['scheme'] ?? '') !== 'https') {
            return null;
        }
        if (in_array($host, ['facebook.com', 'www.facebook.com', 'web.facebook.com', 'm.facebook.com', 'fb.watch'], true)) {
            $isVideo = $host === 'fb.watch'
                || preg_match('#^/(reel|watch|share/v|share/r)/#', $path)
                || preg_match('#/videos/#', $path)
                || ($path === '/watch' || $path === '/watch/');
            if (! $isVideo) {
                return null;
            }
            $vertical = str_starts_with($path, '/reel/') || str_starts_with($path, '/share/r/') || str_starts_with($path, '/share/v/');

            return [
                'src' => 'https://www.facebook.com/plugins/video.php?'.http_build_query(['href' => $url, 'show_text' => 'false']),
                'vertical' => $vertical,
                'title' => $title,
            ];
        }
        if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true)) {
            $id = null;
            if ($host === 'youtu.be') {
                $id = trim($path, '/');
            } elseif (preg_match('#^/(shorts|embed|live)/([\w-]{6,20})#', $path, $mm)) {
                $id = $mm[2];
            } else {
                parse_str($parts['query'] ?? '', $q);
                $id = is_string($q['v'] ?? null) ? $q['v'] : null;
            }
            if (! $id || ! preg_match('/^[\w-]{6,20}$/', $id)) {
                return null;
            }

            return [
                'src' => 'https://www.youtube-nocookie.com/embed/'.$id,
                'vertical' => str_starts_with($path, '/shorts/'),
                'title' => $title,
            ];
        }

        return null;
    }
}
