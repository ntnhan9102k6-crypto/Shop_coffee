<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Hóa đơn #{{ $order->order_code }} – DrinkDrink Coffee</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; margin: 24px; font-size: 14px; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #3E2723; padding-bottom: 12px; margin-bottom: 18px; }
        .brand { font-size: 20px; font-weight: bold; color: #3E2723; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f5ebe0; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .summary { margin-top: 16px; width: 320px; margin-left: auto; }
        .summary td { border: none; padding: 4px 8px; }
        .summary .total { border-top: 2px solid #3E2723; font-weight: bold; font-size: 16px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()" style="padding: 8px 16px; cursor: pointer;">In hóa đơn</button>
        <button onclick="window.close()" style="padding: 8px 16px; cursor: pointer;">Đóng</button>
    </div>

    <div class="header">
        <div>
            <div class="brand">DrinkDrink Coffee</div>
            <div>{{ $storeAddress }}</div>
        </div>
        <div class="text-end">
            <div style="font-size: 18px; font-weight: bold;">HÓA ĐƠN BÁN HÀNG</div>
            <div>Mã đơn: <strong>{{ $order->order_code }}</strong></div>
            <div>Ngày đặt: {{ $order->created_at->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    <div>
        <strong>Khách hàng:</strong> {{ $order->recipient }} &nbsp;|&nbsp;
        <strong>SĐT:</strong> {{ $order->phone }}<br>
        <strong>Hình thức:</strong> {{ $order->delivery_method->label() }}<br>
        <strong>Địa chỉ:</strong> {{ $order->delivery_method === \App\Enums\DeliveryMethod::Pickup ? $storeAddress : $order->shipping_address }}<br>
        <strong>Thanh toán:</strong> {{ $order->payment?->method?->label() }} ({{ $order->payment?->status?->label() }})
    </div>

    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Sản phẩm</th>
                <th>SKU</th>
                <th class="text-end">Đơn giá</th>
                <th class="text-center">SL</th>
                <th class="text-end">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $idx => $item)
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td>
                        <strong>{{ $item->product_name_snapshot }}</strong><br>
                        <small>{{ $item->variant_label_snapshot }}</small>
                    </td>
                    <td>{{ $item->sku_snapshot }}</td>
                    <td class="text-end">{{ format_vnd($item->unit_price) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">{{ format_vnd($item->line_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Tạm tính:</td>
            <td class="text-end">{{ format_vnd($order->subtotal) }}</td>
        </tr>
        @if($order->discount_amount > 0)
            <tr>
                <td>Giảm giá:</td>
                <td class="text-end">-{{ format_vnd($order->discount_amount) }}</td>
            </tr>
        @endif
        <tr>
            <td>Phí vận chuyển:</td>
            <td class="text-end">{{ $order->shipping_fee > 0 ? format_vnd($order->shipping_fee) : 'Miễn phí' }}</td>
        </tr>
        <tr class="total">
            <td>Tổng thanh toán:</td>
            <td class="text-end">{{ format_vnd($order->total) }}</td>
        </tr>
    </table>

    <p style="margin-top: 32px; text-align: center; font-style: italic;">
        Cảm ơn quý khách đã tin tưởng và lựa chọn DrinkDrink Coffee!
    </p>
</body>
</html>
