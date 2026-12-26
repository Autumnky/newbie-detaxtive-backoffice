<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Evidence extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $table = 'evidences';

    protected $fillable = [
        'case_id',
        'slot_order',
        'category',
        'title',
        'description',
        'image_url',
        'deduction_amount',
    ];

    public function taxCase(): BelongsTo
    {
        return $this->belongsTo(TaxCase::class, 'case_id');
    }
}
