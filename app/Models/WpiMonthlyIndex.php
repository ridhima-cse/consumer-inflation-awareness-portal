<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WpiMonthlyIndex extends Model
{
    protected $fillable = [
        'wpi_commodity_id',
        'record_month',
        'index_value',
        'publication_status',
    ];

    protected function casts(): array
    {
        return [
            'record_month' => 'date',
            'index_value' => 'decimal:2',
        ];
    }

    public function commodity(): BelongsTo
    {
        return $this->belongsTo(
            WpiCommodity::class,
            'wpi_commodity_id'
        );
    }
}

