<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpiCommodity extends Model
{
    protected $fillable = [
        'commodity_code',
        'commodity_name',
        'level',
        'commodity_weight',
        'parent_id',
    ];

    public function monthlyIndices(): HasMany
    {
        return $this->hasMany(WpiMonthlyIndex::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            WpiCommodity::class,
            'parent_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            WpiCommodity::class,
            'parent_id'
        );
    }
}
