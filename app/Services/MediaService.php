<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Banner;
use App\Models\ProductImage;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    /**
     * Lưu ảnh trực tiếp vào thư mục public/uploads/{folder} để chạy trên mọi máy không cần storage:link.
     */
    public function uploadLocal(UploadedFile $file, string $folder): string
    {
        $cleanFolder = trim($folder, '/');
        $targetDir = public_path("uploads/{$cleanFolder}");
        File::ensureDirectoryExists($targetDir);

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = now()->format('YmdHis').'-'.Str::random(8).'.'.$extension;
        $file->move($targetDir, $filename);

        return "uploads/{$cleanFolder}/{$filename}";
    }

    /**
     * Tải ảnh lên Cloudinary qua REST API (hỗ trợ cả unsigned upload_preset và signed API key/secret).
     *
     * @throws BusinessRuleException
     */
    public function uploadToCloudinary(UploadedFile $file, string $folder = 'drinkdrink'): string
    {
        $cloudName = trim((string) (Setting::getValue('cloudinary_cloud_name') ?: config('services.cloudinary.cloud_name', env('CLOUDINARY_CLOUD_NAME', ''))));
        $uploadPreset = trim((string) (Setting::getValue('cloudinary_upload_preset') ?: env('CLOUDINARY_UPLOAD_PRESET', '')));
        $apiKey = trim((string) (Setting::getValue('cloudinary_api_key') ?: env('CLOUDINARY_API_KEY', '')));
        $apiSecret = trim((string) (Setting::getValue('cloudinary_api_secret') ?: env('CLOUDINARY_API_SECRET', '')));

        if ($cloudName === '') {
            throw new BusinessRuleException('Chưa cấu hình Cloudinary Cloud Name. Vui lòng thiết lập trong Nội dung & Cấu hình hoặc dán link ảnh Cloudinary trực tiếp.');
        }

        $params = ['folder' => 'drinkdrink/'.trim($folder, '/')];

        if ($uploadPreset !== '') {
            $params['upload_preset'] = $uploadPreset;
        } elseif ($apiKey !== '' && $apiSecret !== '') {
            $timestamp = time();
            $params['timestamp'] = $timestamp;
            ksort($params);
            $toSign = collect($params)
                ->map(fn ($v, $k) => "{$k}={$v}")
                ->implode('&');
            $params['api_key'] = $apiKey;
            $params['signature'] = sha1($toSign.$apiSecret);
        } else {
            throw new BusinessRuleException('Vui lòng cấu hình Upload Preset hoặc API Key / API Secret cho Cloudinary.');
        }

        $response = Http::timeout(25)
            ->attach(
                'file',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName() ?: 'upload.jpg'
            )
            ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", $params);

        if (! $response->successful()) {
            $errorMsg = $response->json('error.message') ?? 'Không thể tải ảnh lên Cloudinary.';
            throw new BusinessRuleException('Lỗi Cloudinary: '.$errorMsg);
        }

        $secureUrl = (string) $response->json('secure_url');
        if ($secureUrl === '') {
            throw new BusinessRuleException('Cloudinary không trả về đường dẫn ảnh hợp lệ.');
        }

        return $secureUrl;
    }

    public function isCloudinaryConfigured(): bool
    {
        $cloudName = trim((string) (Setting::getValue('cloudinary_cloud_name') ?: env('CLOUDINARY_CLOUD_NAME', '')));
        $uploadPreset = trim((string) (Setting::getValue('cloudinary_upload_preset') ?: env('CLOUDINARY_UPLOAD_PRESET', '')));
        $apiKey = trim((string) (Setting::getValue('cloudinary_api_key') ?: env('CLOUDINARY_API_KEY', '')));
        $apiSecret = trim((string) (Setting::getValue('cloudinary_api_secret') ?: env('CLOUDINARY_API_SECRET', '')));

        return $cloudName !== '' && ($uploadPreset !== '' || ($apiKey !== '' && $apiSecret !== ''));
    }

    /**
     * Liệt kê ảnh có sẵn trong thư viện máy chủ cá nhân (public/uploads/* và public/images/*).
     *
     * @return array<int, array{path: string, url: string, name: string, group: string}>
     */
    public function listLibraryImages(string $folder = 'products'): array
    {
        $cleanFolder = trim($folder, '/');
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif'];
        $items = [];

        $scanDirs = [
            "uploads/{$cleanFolder}" => 'Ảnh đã tải lên máy chủ',
            "images/{$cleanFolder}" => 'Thư viện mẫu có sẵn',
        ];

        foreach ($scanDirs as $relativeDir => $groupLabel) {
            $fullDir = public_path($relativeDir);
            if (! File::isDirectory($fullDir)) {
                continue;
            }

            $files = collect(File::files($fullDir))
                ->sortByDesc(fn ($f) => $f->getMTime());

            foreach ($files as $file) {
                $ext = strtolower($file->getExtension());
                if (! in_array($ext, $allowedExt, true)) {
                    continue;
                }
                $relativePath = "{$relativeDir}/{$file->getFilename()}";
                $items[] = [
                    'path' => $relativePath,
                    'url' => asset($relativePath),
                    'name' => $file->getFilename(),
                    'group' => $groupLabel,
                ];
            }
        }

        return $items;
    }

    /**
     * Xóa file ảnh cục bộ nếu không còn bản ghi nào khác sử dụng.
     */
    public function deleteIfUnreferenced(string $path): void
    {
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'images/')) {
            return;
        }

        $usedElsewhere = ProductImage::query()->where('image_path', $path)->exists()
            || Banner::query()->where('image_path', $path)->exists();

        if ($usedElsewhere) {
            return;
        }

        if (str_starts_with($path, 'uploads/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function resolveUrl(?string $path, string $fallback = 'images/placeholder-coffee.svg'): string
    {
        if (! $path) {
            return asset($fallback);
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/') || str_starts_with($path, 'uploads/')) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
