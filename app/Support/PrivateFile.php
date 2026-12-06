<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * File internal (dokumen pegawai, aset BMN, bukti kas) disimpan di storage/app/private,
 * TIDAK bisa diakses langsung dari internet. File hanya bisa dibuka lewat route admin
 * yang memeriksa login & peran pengguna.
 */
class PrivateFile
{
    public const DISK = 'local';

    /** Ekstensi yang boleh disimpan. Ekstensi diambil dari ISI file, bukan nama file kiriman pengguna. */
    public const SAFE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx'];

    public static function safeExtension(UploadedFile $file): string
    {
        $ext = strtolower((string) $file->guessExtension());
        abort_unless(in_array($ext, self::SAFE_EXTENSIONS, true), 422, 'Jenis file tidak diizinkan.');

        return $ext === 'jpeg' ? 'jpg' : $ext;
    }

    public static function store(UploadedFile $file, string $folder): array
    {
        $ext = self::safeExtension($file);
        $path = $file->storeAs(trim($folder, '/').'/'.now()->format('Y/m'), Str::uuid().'.'.$ext, self::DISK);

        return ['path' => $path, 'mime' => $file->getMimeType(), 'size' => $file->getSize()];
    }

    public static function storeImage(UploadedFile $file, string $folder, int $maxWidth = 1600): array
    {
        $ext = self::safeExtension($file);
        $path = trim($folder, '/').'/'.now()->format('Y/m').'/'.Str::uuid().'.'.$ext;

        try {
            if (in_array($ext, ['jpg', 'png', 'webp'], true) && extension_loaded('gd')) {
                $image = (new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver))->read($file->getRealPath());
                if ($image->width() > $maxWidth) {
                    $image->scaleDown(width: $maxWidth);
                }
                $encoded = match ($ext) { 'png' => $image->toPng(), 'webp' => $image->toWebp(82), default => $image->toJpeg(82) };
                Storage::disk(self::DISK)->put($path, (string) $encoded);

                return ['path' => $path, 'mime' => $file->getMimeType(), 'size' => Storage::disk(self::DISK)->size($path)];
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return self::store($file, $folder);
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /** Tampilkan file (inline) atau unduh. */
    public static function response(?string $path, ?string $downloadName = null)
    {
        abort_unless($path && Storage::disk(self::DISK)->exists($path), 404);
        $headers = ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, max-age=600'];

        return $downloadName
            ? Storage::disk(self::DISK)->download($path, $downloadName, $headers)
            : Storage::disk(self::DISK)->response($path, null, $headers);
    }
}
