<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Service extends Model
{
    use HasFactory;

    /**
     * Price lists relation
     */
    public function price_lists(): HasMany
    {
        return $this->hasMany(PriceList::class);
    }
}
