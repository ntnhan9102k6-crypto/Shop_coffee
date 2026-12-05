<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use App\Services\AuditService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly MediaService $mediaService,
    ) {}

    public function index(): View
    {
        $banners = Banner::query()->orderBy('sort_order')->latest()->paginate(10);

        return view('admin.banners.index', compact('banners'));
    }

    public function create(): View
    {
        return view('admin.banners.form', [
            'banner' => new Banner(['status' => 'active', 'sort_order' => 0]),
            'libraryImages' => $this->mediaService->listLibraryImages('banners'),
            'cloudinaryConfigured' => $this->mediaService->isCloudinaryConfigured(),
        ]);
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $data = $request->validated();

        try {
            $path = $this->resolveBannerImagePath($request);
        } catch (BusinessRuleException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        if ($path === null) {
            return back()->withInput()->with('error', 'Vui lòng tải ảnh lên, chọn từ thư viện máy chủ hoặc nhập link Cloudinary.');
        }

        $banner = Banner::query()->create([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'image_path' => $path,
            'link_url' => $data['link_url'] ?? null,
            'start_at' => $data['start_at'] ?? null,
            'end_at' => $data['end_at'] ?? null,
            'status' => $data['status'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ]);

        $this->auditService->log($request->user(), 'banner.created', 'Banner', $banner->id, ['title' => $banner->title]);

        return redirect()->route('admin.banners.index')->with('success', 'Đã thêm banner mới.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', [
            'banner' => $banner,
            'libraryImages' => $this->mediaService->listLibraryImages('banners'),
            'cloudinaryConfigured' => $this->mediaService->isCloudinaryConfigured(),
        ]);
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $data = $request->validated();
        $payload = [
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? null,
            'link_url' => $data['link_url'] ?? null,
            'start_at' => $data['start_at'] ?? null,
            'end_at' => $data['end_at'] ?? null,
            'status' => $data['status'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];

        try {
            $newPath = $this->resolveBannerImagePath($request);
        } catch (BusinessRuleException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $oldPath = $banner->image_path;
        if ($newPath !== null) {
            $payload['image_path'] = $newPath;
        }

        $banner->update($payload);
        if ($newPath !== null && $oldPath !== $newPath) {
            $this->mediaService->deleteIfUnreferenced($oldPath);
        }

        $this->auditService->log($request->user(), 'banner.updated', 'Banner', $banner->id, ['title' => $banner->title]);

        return redirect()->route('admin.banners.index')->with('success', 'Đã cập nhật banner.');
    }

    public function destroy(Request $request, Banner $banner): RedirectResponse
    {
        $oldPath = $banner->image_path;
        $title = $banner->title;
        $id = $banner->id;
        $banner->delete();

        $this->mediaService->deleteIfUnreferenced($oldPath);
        $this->auditService->log($request->user(), 'banner.deleted', 'Banner', $id, ['title' => $title]);

        return redirect()->route('admin.banners.index')->with('success', "Đã xóa banner \"{$title}\".");
    }

    private function resolveBannerImagePath(Request $request): ?string
    {
        if ($request->hasFile('image')) {
            $uploadTarget = $request->input('upload_target', 'local');

            return $uploadTarget === 'cloudinary'
                ? $this->mediaService->uploadToCloudinary($request->file('image'), 'banners')
                : $this->mediaService->uploadLocal($request->file('image'), 'banners');
        }

        $libPath = ltrim((string) $request->input('library_image', ''), '/');
        if ($libPath !== ''
            && (str_starts_with($libPath, 'uploads/') || str_starts_with($libPath, 'images/'))
            && ! str_contains($libPath, '..')
            && File::exists(public_path($libPath))) {
            return $libPath;
        }

        $imageUrl = trim((string) $request->input('image_url', ''));
        if ($imageUrl !== '' && filter_var($imageUrl, FILTER_VALIDATE_URL)) {
            return $imageUrl;
        }

        return null;
    }
}
