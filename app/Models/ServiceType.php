<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description', 'cost'])]
class ServiceType extends Model
{
    use HasFactory;

    /**
     * Transaction relation
     */
    public function transaction(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get formatted number of cost
     */
    public function getFormattedCost(): string
    {
        return 'Rp '.number_format($this->cost, 0, ',', '.');
    }
}
