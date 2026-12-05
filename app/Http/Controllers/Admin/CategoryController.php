<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $categories = Category::query()
            ->with('parent')
            ->withCount('products')
            ->when($keyword !== '', fn ($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'keyword'));
    }

    public function create(): View
    {
        $parents = Category::query()->whereNull('parent_id')->orderBy('sort_order')->get();

        return view('admin.categories.form', [
            'category' => new Category(['status' => 'active', 'sort_order' => 0]),
            'parents' => $parents,
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $category = Category::query()->create($data);
        $this->auditService->log($request->user(), 'category.created', 'Category', $category->id, [
            'name' => $category->name,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã thêm danh mục \"{$category->name}\".");
    }

    public function edit(Category $category): View
    {
        $excludedIds = $category->selfAndDescendantIds();
        $parents = Category::query()
            ->whereNotIn('id', $excludedIds)
            ->orderBy('sort_order')
            ->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $category->update($data);
        $this->auditService->log($request->user(), 'category.updated', 'Category', $category->id, [
            'name' => $category->name,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã cập nhật danh mục \"{$category->name}\".");
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục đang có danh mục con.');
        }

        if ($category->products()->withTrashed()->exists()) {
            return back()->with('error', 'Không thể xóa danh mục đang có sản phẩm liên kết.');
        }

        $name = $category->name;
        $id = $category->id;
        $category->delete();

        $this->auditService->log($request->user(), 'category.deleted', 'Category', $id, ['name' => $name]);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã xóa danh mục \"{$name}\".");
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 2;

        while (
            Category::withTrashed()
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
