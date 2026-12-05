<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Promotion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $dateFrom = $request->query('date_from', now()->subDays(29)->toDateString());
        $dateTo = $request->query('date_to', now()->toDateString());
        $paymentMethod = $request->query('payment_method');

        $baseQuery = Order::query()
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->when($paymentMethod, fn ($q) => $q->whereHas('payment', fn ($pq) => $pq->where('method', $paymentMethod)));

        $eligibleOrders = (clone $baseQuery)->revenueEligible()->with('payment')->get();

        $totalRevenue = (int) $eligibleOrders->sum('total');
        $totalShippingFee = (int) $eligibleOrders->sum('shipping_fee');
        $totalDiscount = (int) $eligibleOrders->sum('discount_amount');
        $eligibleCount = $eligibleOrders->count();
        $avgOrderValue = $eligibleCount > 0 ? floor_vnd($totalRevenue / $eligibleCount) : 0;

        $ordersByStatus = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as count, SUM(total) as amount')
            ->groupBy('status')
            ->get()
            ->keyBy(fn ($row) => $row->status instanceof OrderStatus ? $row->status->value : $row->status);

        $topProducts = OrderItem::query()
            ->selectRaw('sku_snapshot, product_name_snapshot, SUM(quantity) as total_qty, SUM(line_total) as total_sales')
            ->whereHas('order', function ($q) use ($dateFrom, $dateTo, $paymentMethod) {
                $q->revenueEligible()
                    ->whereDate('created_at', '>=', $dateFrom)
                    ->whereDate('created_at', '<=', $dateTo)
                    ->when($paymentMethod, fn ($oq) => $oq->whereHas('payment', fn ($pq) => $pq->where('method', $paymentMethod)));
            })
            ->groupBy('sku_snapshot', 'product_name_snapshot')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $promotionStats = Promotion::query()
            ->withCount(['orders' => function ($q) use ($dateFrom, $dateTo) {
                $q->revenueEligible()
                    ->whereDate('created_at', '>=', $dateFrom)
                    ->whereDate('created_at', '<=', $dateTo);
            }])
            ->withSum(['orders' => function ($q) use ($dateFrom, $dateTo) {
                $q->revenueEligible()
                    ->whereDate('created_at', '>=', $dateFrom)
                    ->whereDate('created_at', '<=', $dateTo);
            }], 'discount_amount')
            ->get();

        $statuses = OrderStatus::cases();
        $paymentMethods = PaymentMethod::cases();

        return view('admin.reports.index', compact(
            'dateFrom',
            'dateTo',
            'paymentMethod',
            'totalRevenue',
            'totalShippingFee',
            'totalDiscount',
            'eligibleCount',
            'avgOrderValue',
            'ordersByStatus',
            'topProducts',
            'promotionStats',
            'statuses',
            'paymentMethods'
        ));
    }

    /**
     * Dữ liệu biểu đồ doanh thu theo ngày cho Chart.js (FR-RPT-01, mục 4.3).
     */
    public function revenueData(Request $request): JsonResponse
    {
        $dateFrom = Carbon::parse($request->query('date_from', now()->subDays(29)->toDateString()))->startOfDay();
        $dateTo = Carbon::parse($request->query('date_to', now()->toDateString()))->endOfDay();
        $paymentMethod = $request->query('payment_method');

        if ($dateFrom->gt($dateTo)) {
            return response()->json([
                'success' => false,
                'message' => 'Ngày bắt đầu phải nhỏ hơn hoặc bằng ngày kết thúc.',
                'data' => null,
            ], 422);
        }

        $orders = Order::query()
            ->revenueEligible()
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->when($paymentMethod, fn ($q) => $q->whereHas('payment', fn ($pq) => $pq->where('method', $paymentMethod)))
            ->get(['created_at', 'total']);

        $grouped = $orders->groupBy(fn (Order $order) => $order->created_at->format('Y-m-d'))
            ->map(fn ($group) => (int) $group->sum('total'));

        $labels = [];
        $values = [];
        $cursor = $dateFrom->copy();

        while ($cursor->lte($dateTo)) {
            $key = $cursor->format('Y-m-d');
            $labels[] = $cursor->format('d/m');
            $values[] = $grouped->get($key, 0);
            $cursor->addDay();
        }

        return response()->json([
            'success' => true,
            'message' => 'Tải dữ liệu doanh thu thành công.',
            'data' => [
                'labels' => $labels,
                'values' => $values,
            ],
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $dateFrom = $request->query('date_from', now()->subDays(29)->toDateString());
        $dateTo = $request->query('date_to', now()->toDateString());

        $orders = Order::query()
            ->with(['user', 'payment'])
            ->whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->latest()
            ->get();

        $filename = "bao-cao-don-hang-{$dateFrom}-{$dateTo}.csv";

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM để Excel hiển thị đúng tiếng Việt
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Mã đơn', 'Ngày đặt', 'Khách hàng', 'SĐT', 'Hình thức', 'Thanh toán', 'Trạng thái thanh toán', 'Trạng thái đơn', 'Tạm tính', 'Giảm giá', 'Phí ship', 'Tổng cộng']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_code,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->recipient,
                    $order->phone,
                    $order->delivery_method->label(),
                    $order->payment?->method?->label() ?? '',
                    $order->payment?->status?->label() ?? '',
                    $order->status->label(),
                    $order->subtotal,
                    $order->discount_amount,
                    $order->shipping_fee,
                    $order->total,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
