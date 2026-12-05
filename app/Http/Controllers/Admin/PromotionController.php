<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DiscountType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Promotion;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $promotions = Promotion::query()
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where('code', 'like', "%{$keyword}%")
                    ->orWhere('name', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.promotions.index', compact('promotions', 'keyword'));
    }

    public function create(): View
    {
        return view('admin.promotions.form', [
            'promotion' => new Promotion([
                'discount_type' => DiscountType::Percent,
                'min_order_amount' => 0,
                'status' => 'active',
                'start_at' => now(),
                'end_at' => now()->addMonth(),
            ]),
            'discountTypes' => DiscountType::cases(),
        ]);
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $promotion = Promotion::query()->create($request->validated());

        $this->auditService->log($request->user(), 'promotion.created', 'Promotion', $promotion->id, [
            'code' => $promotion->code,
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Đã tạo mã giảm giá \"{$promotion->code}\".");
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.form', [
            'promotion' => $promotion,
            'discountTypes' => DiscountType::cases(),
        ]);
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $promotion->update($request->validated());

        $this->auditService->log($request->user(), 'promotion.updated', 'Promotion', $promotion->id, [
            'code' => $promotion->code,
        ]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Đã cập nhật mã giảm giá \"{$promotion->code}\".");
    }

    public function destroy(Request $request, Promotion $promotion): RedirectResponse
    {
        $code = $promotion->code;
        $id = $promotion->id;
        $promotion->delete();

        $this->auditService->log($request->user(), 'promotion.deleted', 'Promotion', $id, ['code' => $code]);

        return redirect()->route('admin.promotions.index')
            ->with('success', "Đã xóa mềm mã giảm giá \"{$code}\".");
    }
}
