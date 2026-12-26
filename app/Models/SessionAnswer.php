<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionAnswer extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = [
        'session_id',
        'case_id',
        'submitted_taxable',
        'is_correct',
        'time_spent_sec',
        'case_snapshot',
        'answered_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_taxable' => 'boolean',
            'is_correct' => 'boolean',
            'case_snapshot' => 'array',
            'answered_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(GameSession::class, 'session_id');
    }

    public function taxCase(): BelongsTo
    {
        return $this->belongsTo(TaxCase::class, 'case_id');
    }
}
