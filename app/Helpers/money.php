<?php

if (! function_exists('floor_vnd')) {
    /**
     * Làm tròn xuống đến đồng cho giá trị tiền tệ VND (BR-14).
     */
    function floor_vnd(int|float|string $amount): int
    {
        return max(0, (int) floor((float) $amount));
    }
}

if (! function_exists('format_vnd')) {
    /**
     * Định dạng tiền tệ VND theo chuẩn Việt Nam: 150.000đ (NFR-LOC-01, BR-14).
     */
    function format_vnd(int|float|string|null $amount): string
    {
        $value = (int) floor((float) ($amount ?? 0));

        return number_format($value, 0, ',', '.').'đ';
    }
}
