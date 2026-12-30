<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InflationRecord extends Model
{
    protected $fillable = [
        'category_id',
        'commodity_name',
        'record_date',
        'index_value'
    ];

    protected function casts(): array
    {
        return [
            'record_date' => 'date',
            'index_value' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}