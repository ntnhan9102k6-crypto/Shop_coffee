<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    protected $fillable = [
        'order_id',
        'old_status',
        'new_status',
        'note',
        'changed_by',
        'changed_at',
    ];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    public function getOldStatusLabelAttribute(): string
    {
        if (! $this->old_status) {
            return 'Khởi tạo';
        }

        return OrderStatus::tryFrom($this->old_status)?->label() ?? $this->old_status;
    }

    public function getNewStatusLabelAttribute(): string
    {
        return OrderStatus::tryFrom($this->new_status)?->label() ?? $this->new_status;
    }
}
