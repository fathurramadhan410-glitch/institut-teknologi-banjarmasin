<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortalMedia
{
    public static function url(?string $value, ?string $fallback = null): string
    {
        $raw = trim((string) $value);

        if ($raw === '' || self::isWindowsPath($raw)) {
            return $fallback ?? '';
        }

        if (Str::startsWith($raw, ['http://', 'https://', '//', 'data:'])) {
            return $raw;
        }

        $clean = ltrim($raw, '/');

        if (Str::startsWith($clean, ['images/', 'storage/', 'assets/'])) {
            return asset($clean);
        }

        return Storage::disk(config('filesystems.default'))->url($clean);
    }

    public static function diskPath(?string $value, string $folder): ?string
    {
        $raw = trim((string) $value);

        if ($raw === '' || self::isWindowsPath($raw)) {
            return null;
        }

        $defaultDisk = config('filesystems.default');
        $baseUrl = rtrim((string) config("filesystems.disks.{$defaultDisk}.url"), '/');

        if (Str::startsWith($raw, ['http://', 'https://', '//'])) {
            if ($baseUrl === '' || !Str::startsWith($raw, $baseUrl . '/')) {
                return null;
            }
            $path = ltrim(Str::before(Str::after($raw, $baseUrl . '/'), '?'), '/');

            return Str::startsWith($path, $folder . '/') ? $path : null;
        }

        if (Str::contains($raw, '/' . $folder . '/')) {
            $path = $folder . '/' . Str::before(Str::after($raw, '/' . $folder . '/'), '?');

            return self::isValidRelativePath($path) ? $path : null;
        }

        if (Str::startsWith($raw, $folder . '/')) {
            $path = Str::before($raw, '?');

            return self::isValidRelativePath($path) ? $path : null;
        }

        return null;
    }

    private static function isWindowsPath(string $value): bool
    {
        return Str::contains($value, '\\') || (bool) preg_match('/^[a-zA-Z]:/', $value);
    }

    private static function isValidRelativePath(string $path): bool
    {
        return $path !== '' && !Str::contains($path, ['..', '\\']) && !Str::startsWith($path, '/');
    }
}
