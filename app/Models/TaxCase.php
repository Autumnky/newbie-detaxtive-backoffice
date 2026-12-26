<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Maps to table `cases` (named TaxCase because `Case` is a reserved PHP keyword).
 */
class TaxCase extends Model
{
    use HasUuids;

    protected $table = 'cases';

    protected $fillable = [
        'case_code',
        'client_name',
        'client_age',
        'client_occupation',
        'client_avatar_url',
        'checklist_group_id',
        'question',
        'tax_form_answer',
        'total_gross_income',
        'total_expense_deduction',
        'personal_allowance',
        'other_deduction',
        'net_income',
        'is_multi_income',
        'is_taxable',
        'tax_explanation',
        'filing_reason',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'is_multi_income' => 'boolean',
            'is_taxable' => 'boolean',
            'is_deleted' => 'boolean',
        ];
    }

    public function checklistGroup(): BelongsTo
    {
        return $this->belongsTo(ChecklistGroup::class, 'checklist_group_id');
    }

    public function incomeSources(): HasMany
    {
        return $this->hasMany(CaseIncomeSource::class, 'case_id')->orderBy('sort_order');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'case_id')->orderBy('slot_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }
}
