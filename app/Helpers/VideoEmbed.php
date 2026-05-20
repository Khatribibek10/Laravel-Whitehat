<?php

namespace App\Helpers;

class VideoEmbed
{
    public static function toEmbedUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0&modestbranding=1';
        }

        if (preg_match('/vimeo\.com\/(\d+)/', $url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1];
        }

        if (preg_match('/dailymotion\.com\/video\/([a-zA-Z0-9]+)/', $url, $matches)) {
            return 'https://www.dailymotion.com/embed/video/' . $matches[1];
        }

        if (filter_var($url, FILTER_VALIDATE_URL) && str_contains($url, 'embed')) {
            return $url;
        }

        return $url;
    }

    public static function isVideoUrl(?string $url): bool
    {
        if (empty($url)) {
            return false;
        }

        return (bool) preg_match('/(youtube\.com|youtu\.be|vimeo\.com|dailymotion\.com)/i', $url);
    }

    public static function isDriveLink(?string $url): bool
    {
        if (empty($url)) {
            return false;
        }

        return (bool) preg_match('/(drive\.google\.com)/i', $url);
    }
}
