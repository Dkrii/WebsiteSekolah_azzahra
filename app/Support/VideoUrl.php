<?php

namespace App\Support;

class VideoUrl
{
    public static function detectPlatform(?string $url): string
    {
        $value = strtolower((string) $url);

        if ($value === '') {
            return 'lainnya';
        }

        if (str_contains($value, 'youtube.com') || str_contains($value, 'youtu.be')) {
            return 'youtube';
        }

        if (str_contains($value, 'vimeo.com')) {
            return 'vimeo';
        }

        if (str_contains($value, 'tiktok.com')) {
            return 'tiktok';
        }

        return 'lainnya';
    }

    public static function toEmbedUrl(?string $url): ?string
    {
        $value = trim((string) $url);
        if ($value === '') {
            return null;
        }

        $platform = static::detectPlatform($value);

        if ($platform === 'youtube') {
            $videoId = static::extractYoutubeId($value);
            return $videoId ? 'https://www.youtube.com/embed/' . $videoId : null;
        }

        if ($platform === 'vimeo') {
            $videoId = static::extractVimeoId($value);
            return $videoId ? 'https://player.vimeo.com/video/' . $videoId : null;
        }

        return null;
    }

    private static function extractYoutubeId(string $url): ?string
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return null;
        }

        $host = strtolower($parts['host'] ?? '');
        $path = $parts['path'] ?? '';

        if (str_contains($host, 'youtu.be')) {
            return trim($path, '/') ?: null;
        }

        if (str_contains($host, 'youtube.com')) {
            if (str_starts_with($path, '/embed/')) {
                return trim(substr($path, strlen('/embed/')), '/');
            }

            if (str_starts_with($path, '/shorts/')) {
                return trim(substr($path, strlen('/shorts/')), '/');
            }

            parse_str($parts['query'] ?? '', $query);
            return $query['v'] ?? null;
        }

        return null;
    }

    private static function extractVimeoId(string $url): ?string
    {
        $parts = parse_url($url);
        if ($parts === false) {
            return null;
        }

        $path = trim((string) ($parts['path'] ?? ''), '/');
        if ($path === '') {
            return null;
        }

        $segments = explode('/', $path);
        $lastSegment = end($segments);

        return ctype_digit((string) $lastSegment) ? (string) $lastSegment : null;
    }
}
