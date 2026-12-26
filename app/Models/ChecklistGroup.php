<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChecklistGroup extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'title',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(ChecklistItem::class, 'group_id')
            ->orderBy('step_number')
            ->orderBy('sort_order');
    }

    public function cases(): HasMany
    {
        return $this->hasMany(TaxCase::class, 'checklist_group_id');
    }
}
