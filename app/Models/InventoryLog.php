<?php

namespace App\Models;

use App\Enums\InventoryReason;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLog extends Model
{
    protected $fillable = [
        'variant_id',
        'change_qty',
        'qty_after',
        'reason',
        'reference',
        'note',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'change_qty' => 'integer',
            'qty_after' => 'integer',
            'reason' => InventoryReason::class,
        ];
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
