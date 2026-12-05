<?php

namespace App\Http\Controllers\Shop;

use App\Enums\CoffeeType;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'coffee_type', 'min_price', 'max_price', 'sort']);

        $products = Product::query()
            ->active()
            ->with(['primaryImage', 'activeVariants', 'category'])
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        $coffeeTypes = CoffeeType::cases();

        return view('shop.products.index', [
            'products' => $products,
            'categories' => $categories,
            'coffeeTypes' => $coffeeTypes,
            'currentCategory' => null,
            'filters' => $filters,
        ]);
    }

    public function category(Request $request, string $slug): View
    {
        $currentCategory = Category::query()->active()->where('slug', $slug)->firstOrFail();
        $filters = array_merge(
            $request->only(['q', 'coffee_type', 'min_price', 'max_price', 'sort']),
            ['category' => $currentCategory->slug]
        );

        $products = Product::query()
            ->active()
            ->with(['primaryImage', 'activeVariants', 'category'])
            ->filter($filters)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->active()->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        $coffeeTypes = CoffeeType::cases();

        return view('shop.products.index', [
            'products' => $products,
            'categories' => $categories,
            'coffeeTypes' => $coffeeTypes,
            'currentCategory' => $currentCategory,
            'filters' => $filters,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->active()
            ->with([
                'category',
                'images',
                'activeVariants',
                'visibleReviews.user',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->with(['primaryImage', 'activeVariants', 'category'])
            ->take(4)
            ->get();

        $reviewableItems = collect();
        if (Auth::check()) {
            $variantIds = $product->variants()->withTrashed()->pluck('id');
            $reviewableItems = OrderItem::query()
                ->whereIn('variant_id', $variantIds)
                ->whereHas('order', function ($q) {
                    $q->where('user_id', Auth::id())
                        ->whereIn('status', [OrderStatus::Delivered->value, OrderStatus::Completed->value]);
                })
                ->doesntHave('review')
                ->with('order')
                ->get();
        }

        $avgRating = $product->visibleReviews->count() > 0
            ? round($product->visibleReviews->avg('rating'), 1)
            : 0;

        return view('shop.products.show', compact(
            'product',
            'relatedProducts',
            'reviewableItems',
            'avgRating'
        ));
    }

    /**
     * Gợi ý tìm kiếm AJAX (FR-PRO-08): tối đa 5 sản phẩm.
     */
    public function suggest(Request $request): JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        if (mb_strlen($keyword) < 1) {
            return response()->json([
                'success' => true,
                'message' => '',
                'data' => [],
            ]);
        }

        $products = Product::query()
            ->active()
            ->with(['primaryImage', 'activeVariants'])
            ->filter(['q' => $keyword])
            ->take(5)
            ->get()
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'url' => route('products.show', $p->slug),
                'image' => $p->primary_image_url,
                'price_formatted' => format_vnd($p->min_price ?? 0),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Tìm thấy '.$products->count().' gợi ý.',
            'data' => $products,
        ]);
    }
}
