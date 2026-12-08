<?php
namespace App\Support;

final class BrandAssets
{
    public static function logoPath(): ?string
    {
        $relative = config('branding.logo_path');
        if (blank($relative)) {
            return null;
        }
        $root = realpath(public_path());
        $path = realpath(public_path($relative));
        if (! $path || ! str_starts_with($path, $root.DIRECTORY_SEPARATOR) || ! is_file($path)
            || ! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['png', 'jpg', 'jpeg', 'svg', 'webp'], true)) {
            throw new \RuntimeException('ECOSYNC_LOGO_PATH must point to an approved local image inside public/.');
        }
        return $path;
    }

    public static function logoUrl(): ?string
    {
        return self::logoPath() ? asset(config('branding.logo_path')) : null;
    }

    public static function iconUrl(): string
    {
        return self::logoUrl() ?? asset(config('branding.temporary_document_mark'));
    }

    public static function documentImage(): string
    {
        $path = self::logoPath() ?? public_path(config('branding.temporary_document_mark'));
        $type = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'svg' => 'image/svg+xml', 'jpg', 'jpeg' => 'image/jpeg', 'webp' => 'image/webp', default => 'image/png',
        };
        return 'data:'.$type.';base64,'.base64_encode(file_get_contents($path));
    }
}
