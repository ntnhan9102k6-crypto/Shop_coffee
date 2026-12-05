<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CoffeeType;
use App\Enums\ProductStatus;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\AuditService;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly MediaService $mediaService,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'status', 'coffee_type']);

        $products = Product::query()
            ->with(['category', 'primaryImage', 'variants'])
            ->when(! empty($filters['q']), function ($q) use ($filters) {
                $keyword = trim((string) $filters['q']);
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhereHas('variants', fn ($vq) => $vq->where('sku', 'like', "%{$keyword}%"));
                });
            })
            ->when(! empty($filters['category_id']), fn ($q) => $q->where('category_id', (int) $filters['category_id']))
            ->when(! empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['coffee_type']), fn ($q) => $q->where('coffee_type', $filters['coffee_type']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()->orderBy('sort_order')->get();
        $statuses = ProductStatus::cases();
        $coffeeTypes = CoffeeType::cases();

        return view('admin.products.index', compact(
            'products',
            'categories',
            'statuses',
            'coffeeTypes',
            'filters'
        ));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('sort_order')->get();
        $statuses = ProductStatus::cases();
        $coffeeTypes = CoffeeType::cases();
        $libraryImages = $this->mediaService->listLibraryImages('products');
        $cloudinaryConfigured = $this->mediaService->isCloudinaryConfigured();

        return view('admin.products.create', compact('categories', 'statuses', 'coffeeTypes', 'libraryImages', 'cloudinaryConfigured'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hasInitialVariant = $request->filled('initial_sku') && $request->filled('initial_price');
        $resolvedPaths = [];

        try {
            $resolvedPaths = $this->resolveImagePaths($request);
        } catch (BusinessRuleException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        // IC-30: Sản phẩm active phải có >= 1 biến thể active và >= 1 ảnh
        if ($data['status'] === ProductStatus::Active->value && (! $hasInitialVariant || $resolvedPaths === [])) {
            return back()
                ->withInput()
                ->with('error', 'Để xuất bản sản phẩm (Đang kinh doanh), vui lòng nhập ít nhất 1 biến thể đầu tiên và chọn/tải lên ít nhất 1 hình ảnh, hoặc lưu dưới dạng Bản nháp.');
        }

        if ($hasInitialVariant) {
            $request->validate([
                'initial_sku' => ['required', 'string', 'max:50', 'unique:product_variants,sku'],
                'initial_price' => ['required', 'integer', 'min:1'],
                'initial_stock_qty' => ['required', 'integer', 'min:0'],
                'initial_weight_gram' => ['nullable', 'integer', 'min:1'],
                'initial_grind_type' => ['nullable', 'string', 'max:50'],
            ]);
        }

        $product = DB::transaction(function () use ($request, $data, $hasInitialVariant, $resolvedPaths) {
            $product = Product::query()->create([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name']),
                'coffee_type' => $data['coffee_type'],
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'origin' => $data['origin'] ?? null,
                'roast_level' => $data['roast_level'] ?? null,
                'status' => $data['status'],
                'is_featured' => $request->boolean('is_featured'),
            ]);

            if ($hasInitialVariant) {
                $product->variants()->create([
                    'sku' => strtoupper(trim((string) $request->input('initial_sku'))),
                    'weight_gram' => $request->input('initial_weight_gram') ? (int) $request->input('initial_weight_gram') : null,
                    'grind_type' => $request->input('initial_grind_type') ?: null,
                    'price' => (int) $request->input('initial_price'),
                    'stock_qty' => (int) $request->input('initial_stock_qty', 0),
                    'low_stock_threshold' => 10,
                    'status' => 'active',
                ]);
            }

            if ($resolvedPaths !== []) {
                $this->attachImagePaths($product, $resolvedPaths);
            }

            return $product;
        });

        $this->auditService->log($request->user(), 'product.created', 'Product', $product->id, [
            'name' => $product->name,
        ]);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Đã tạo sản phẩm \"{$product->name}\". Bạn có thể quản lý thêm biến thể và thư viện ảnh bên dưới.");
    }

    public function edit(Product $product): View
    {
        $product->load(['variants', 'images', 'category']);
        $categories = Category::query()->orderBy('sort_order')->get();
        $statuses = ProductStatus::cases();
        $coffeeTypes = CoffeeType::cases();
        $libraryImages = $this->mediaService->listLibraryImages('products');
        $cloudinaryConfigured = $this->mediaService->isCloudinaryConfigured();

        return view('admin.products.edit', compact('product', 'categories', 'statuses', 'coffeeTypes', 'libraryImages', 'cloudinaryConfigured'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        try {
            $resolvedPaths = $this->resolveImagePaths($request);
        } catch (BusinessRuleException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $activeVariantCount = $product->variants()->where('status', 'active')->count();
        $existingImageCount = $product->images()->count();
        $newImagesCount = count($resolvedPaths);

        // IC-30
        if ($data['status'] === ProductStatus::Active->value && ($activeVariantCount < 1 || ($existingImageCount + $newImagesCount) < 1)) {
            return back()
                ->withInput()
                ->with('error', 'Sản phẩm xuất bản (Đang kinh doanh) phải có ít nhất 1 biến thể đang hoạt động và 1 hình ảnh.');
        }

        DB::transaction(function () use ($request, $product, $data, $resolvedPaths) {
            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $this->uniqueSlug($data['name'], $product->id),
                'coffee_type' => $data['coffee_type'],
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'origin' => $data['origin'] ?? null,
                'roast_level' => $data['roast_level'] ?? null,
                'status' => $data['status'],
                'is_featured' => $request->boolean('is_featured'),
            ]);

            if ($resolvedPaths !== []) {
                $this->attachImagePaths($product, $resolvedPaths);
            }
        });

        $this->auditService->log($request->user(), 'product.updated', 'Product', $product->id, [
            'name' => $product->name,
            'status' => $product->status->value,
        ]);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', "Đã cập nhật sản phẩm \"{$product->name}\".");
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $name = $product->name;
        $id = $product->id;
        $product->delete();

        $this->auditService->log($request->user(), 'product.soft_deleted', 'Product', $id, ['name' => $name]);

        return redirect()->route('admin.products.index')
            ->with('success', "Đã xóa mềm sản phẩm \"{$name}\". Lịch sử đơn hàng cũ vẫn được bảo toàn.");
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        DB::transaction(function () use ($product, $image) {
            $product->images()->update(['is_primary' => false]);
            $image->update(['is_primary' => true]);
        });

        return back()->with('success', 'Đã đặt làm ảnh đại diện sản phẩm.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_if($image->product_id !== $product->id, 404);

        if ($product->status === ProductStatus::Active && $product->images()->count() <= 1) {
            return back()->with('error', 'Sản phẩm đang kinh doanh phải giữ lại ít nhất 1 hình ảnh.');
        }

        $wasPrimary = $image->is_primary;
        $path = $image->image_path;
        $image->delete();
        $this->mediaService->deleteIfUnreferenced($path);

        if ($wasPrimary) {
            $fallback = $product->images()->orderBy('sort_order')->first();
            $fallback?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Đã xóa hình ảnh sản phẩm.');
    }

    /**
     * @return array<int, string>
     */
    private function resolveImagePaths(Request $request): array
    {
        $paths = [];
        $uploadTarget = $request->input('upload_target', 'local');

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $paths[] = $uploadTarget === 'cloudinary'
                    ? $this->mediaService->uploadToCloudinary($file, 'products')
                    : $this->mediaService->uploadLocal($file, 'products');
            }
        }

        foreach ((array) $request->input('library_images', []) as $libPath) {
            $clean = ltrim((string) $libPath, '/');
            if ((str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'images/'))
                && ! str_contains($clean, '..')
                && File::exists(public_path($clean))) {
                $paths[] = $clean;
            }
        }

        $rawUrls = trim((string) $request->input('image_urls', ''));
        if ($rawUrls !== '') {
            $lines = preg_split('/[\r\n,]+/', $rawUrls) ?: [];
            foreach ($lines as $line) {
                $url = trim($line);
                if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL)) {
                    $paths[] = $url;
                }
            }
        }

        return array_values(array_unique($paths));
    }

    private function attachImagePaths(Product $product, array $paths): void
    {
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $nextOrder = (int) $product->images()->max('sort_order') + 1;

        foreach ($paths as $idx => $path) {
            $product->images()->create([
                'image_path' => $path,
                'alt_text' => $product->name,
                'sort_order' => $nextOrder + $idx,
                'is_primary' => ! $hasPrimary && $idx === 0,
            ]);
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 2;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
