<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Foto
{
    public static function disk(): string
    {
        return config('filesystems.foto_disk', 'public');
    }

    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return Storage::disk(self::disk())->url(ltrim($path, '/'));
    }
}
