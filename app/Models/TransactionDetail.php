<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'transaction_id',
    'price_list_id',
    'quantity',
    'price',
    'sub_total',
])]
class TransactionDetail extends Model
{
    use HasFactory;

    /**
     * Transaction relation
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Price list relation
     */
    public function price_list(): BelongsTo
    {
        return $this->belongsTo(PriceList::class);
    }

    /**
     * Get formatted number of price
     */
    public function getFormattedPrice(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    /**
     * Get formatted number of sub total
     */
    public function getFormattedSubTotal(): string
    {
        return 'Rp '.number_format($this->sub_total, 0, ',', '.');
    }
}
