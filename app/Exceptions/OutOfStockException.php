<?php

namespace App\Exceptions;

class OutOfStockException extends BusinessRuleException
{
    public function __construct(string $message = 'Sản phẩm trong giỏ hàng đã hết hoặc không đủ số lượng tồn kho.')
    {
        parent::__construct($message, 422);
    }
}
