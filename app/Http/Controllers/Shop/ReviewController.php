<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Shop\ReviewRequest;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Product $product): RedirectResponse
    {
        $orderItem = OrderItem::query()
            ->with(['order', 'variant'])
            ->findOrFail((int) $request->validated('order_item_id'));

        if ($orderItem->variant?->product_id !== $product->id) {
            return back()->with('error', 'Dòng đơn hàng không khớp với sản phẩm này.');
        }

        $this->authorize('create', $orderItem);

        Review::query()->create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'order_item_id' => $orderItem->id,
            'rating' => (int) $request->validated('rating'),
            'comment' => $request->validated('comment'),
            'status' => 'visible',
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá sản phẩm!');
    }
}
