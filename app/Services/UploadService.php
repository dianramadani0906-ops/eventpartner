<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UploadService
{
    public static function effectiveMaxKb(): int
    {
        $appMaxKb = max(512, (int) config('uploads.max_kb', 5120));
        $uploadIniKb = self::iniSizeToKb((string) ini_get('upload_max_filesize'));
        $postIniKb = self::iniSizeToKb((string) ini_get('post_max_size'));

        $limits = array_filter([$appMaxKb, $uploadIniKb, $postIniKb], fn (int $v) => $v > 0);

        return min($limits);
    }

    public static function effectiveMaxLabel(): string
    {
        $kb = self::effectiveMaxKb();
        if ($kb >= 1024) {
            $mb = round($kb / 1024, 1);

            return rtrim(rtrim(number_format($mb, 1, '.', ''), '0'), '.').' MB';
        }

        return $kb.' KB';
    }

    public static function allowedExtensions(): array
    {
        return array_keys(config('uploads.allowed_mimes', []));
    }

    public static function allowedExtensionsRule(): string
    {
        return implode(',', self::allowedExtensions());
    }

    public static function acceptAttribute(): string
    {
        return implode(',', array_map(fn (string $ext) => '.'.$ext, self::allowedExtensions()));
    }

    public static function phpUploadErrorMessage(int $errorCode, string $label): ?string
    {
        $maxLabel = self::effectiveMaxLabel();

        return match ($errorCode) {
            UPLOAD_ERR_OK => null,
            UPLOAD_ERR_INI_SIZE => "Ukuran {$label} melebihi batas maksimal server ({$maxLabel}).",
            UPLOAD_ERR_FORM_SIZE => "Ukuran {$label} melebihi batas maksimal formulir ({$maxLabel}).",
            UPLOAD_ERR_PARTIAL => "File {$label} hanya terunggah sebagian. Silakan unggah ulang.",
            UPLOAD_ERR_NO_TMP_DIR => "Direktori sementara server tidak tersedia saat mengunggah {$label}.",
            UPLOAD_ERR_CANT_WRITE => "Server gagal menulis file {$label} ke disk.",
            UPLOAD_ERR_EXTENSION => "Upload {$label} dihentikan oleh ekstensi PHP server.",
            default => "File {$label} gagal diunggah (kode error: {$errorCode}).",
        };
    }

    public static function validateUploadedFile(UploadedFile $file, string $field, string $label): void
    {
        if (! $file->isValid()) {
            $msg = self::phpUploadErrorMessage($file->getError(), $label)
                ?? "File {$label} gagal diunggah.";

            throw ValidationException::withMessages([$field => $msg]);
        }

        $maxBytes = self::effectiveMaxKb() * 1024;
        if ($file->getSize() === false || $file->getSize() === 0) {
            throw ValidationException::withMessages([
                $field => "File {$label} kosong atau rusak.",
            ]);
        }

        if ($file->getSize() > $maxBytes) {
            $maxLabel = self::effectiveMaxLabel();
            throw ValidationException::withMessages([
                $field => "Ukuran {$label} maksimal {$maxLabel}.",
            ]);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $blockedExt = config('uploads.blocked_extensions', []);
        $allowedMimes = config('uploads.allowed_mimes', []);

        if (in_array($ext, $blockedExt, true) || ! array_key_exists($ext, $allowedMimes)) {
            throw ValidationException::withMessages([
                $field => "Format file {$label} (.{$ext}) tidak diizinkan.",
            ]);
        }

        $detectedMime = strtolower((string) ($file->getMimeType() ?: ''));
        $blockedMimes = config('uploads.blocked_mimes', []);

        if ($detectedMime !== '' && in_array($detectedMime, $blockedMimes, true)) {
            throw ValidationException::withMessages([
                $field => "Tipe konten file {$label} ({$detectedMime}) ditolak demi keamanan.",
            ]);
        }

        $expectedMimes = $allowedMimes[$ext];
        if ($detectedMime !== '' && ! in_array($detectedMime, $expectedMimes, true)) {
            throw ValidationException::withMessages([
                $field => "Isi file {$label} ({$detectedMime}) tidak sesuai dengan ekstensi .{$ext}.",
            ]);
        }
    }

    public static function storePrivate(UploadedFile $file, string $directory): array
    {
        $path = $file->store($directory, 'local');
        if (! $path || ! Storage::disk('local')->exists($path)) {
            throw new \RuntimeException('Gagal menyimpan file ke penyimpanan privat.');
        }

        return [
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
            'file_size' => (int) $file->getSize(),
        ];
    }

    public static function cleanupPrivatePaths(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && Storage::disk('local')->exists($path)) {
                Storage::disk('local')->delete($path);
            }
        }
    }

    private static function iniSizeToKb(string $val): int
    {
        $val = trim($val);
        if ($val === '' || $val === '0' || $val === '-1') {
            return 0;
        }

        $unit = strtolower(substr($val, -1));
        $num = (int) $val;

        return match ($unit) {
            'g' => $num * 1024 * 1024,
            'm' => $num * 1024,
            'k' => $num,
            default => (int) floor($num / 1024),
        };
    }
}
