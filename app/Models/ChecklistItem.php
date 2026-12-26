<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChecklistItem extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = [
        'group_id',
        'step_number',
        'content',
        'sort_order',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(ChecklistGroup::class, 'group_id');
    }
}
