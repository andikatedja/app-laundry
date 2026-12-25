<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'item_id',
    'category_id',
    'service_id',
    'price',
])]
class PriceList extends Model
{
    use HasFactory;

    /**
     * Item relation
     */
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Category relation
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Service relation
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Transaction detail relation
     */
    public function transaction_detail(): BelongsTo
    {
        return $this->belongsTo(TransactionDetail::class);
    }

    /**
     * Get formatted number of price
     */
    public function getFormattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }
}
