<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseIncomeSource extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'case_id',
        'income_type',
        'gross_amount',
        'calc_mode',
        'calc_rate',
        'calc_cap',
        'calc_amount',
        'expense_cap_group',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'calc_rate' => 'float',
        ];
    }

    public function taxCase(): BelongsTo
    {
        return $this->belongsTo(TaxCase::class, 'case_id');
    }
}
