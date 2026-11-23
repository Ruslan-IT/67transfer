<?php

namespace App\Support;

class Media
{
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        // Root-relative URL: works even when APP_URL on production is wrong/stale.
        // Filament/Storage still use the public disk `url` prefix from config.
        if (str_starts_with($path, 'storage/')) {
            return '/'.$path;
        }

        return '/storage/'.$path;
    }

    public static function isManagedPath(?string $path): bool
    {
        return filled($path)
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://')
            && ! str_starts_with(ltrim($path, '/'), 'images/');
    }
}
