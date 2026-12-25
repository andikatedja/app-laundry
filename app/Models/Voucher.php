<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'description',
    'discount_value',
    'point_need',
])]
class Voucher extends Model
{
    use HasFactory;

    /**
     * User voucher relation
     */
    public function user_vouchers(): HasMany
    {
        return $this->hasMany(UserVoucher::class);
    }
}
