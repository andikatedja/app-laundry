<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Status extends Model
{
    use HasFactory;

    /**
     * Transaction relation
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
