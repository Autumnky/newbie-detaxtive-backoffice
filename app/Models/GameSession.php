<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameSession extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = [
        'detective_code',
        'player_name',
        'avatar_key',
        'drawn_case_ids',
        'credibility',
        'correct_count',
        'total_time_sec',
        'department_key',
        'reported_in_at',
        'is_visible_on_tv',
        'is_deleted',
    ];

    protected function casts(): array
    {
        return [
            'drawn_case_ids' => 'array',
            'reported_in_at' => 'datetime',
            'is_visible_on_tv' => 'boolean',
            'is_deleted' => 'boolean',
        ];
    }

    public function answers(): HasMany
    {
        return $this->hasMany(SessionAnswer::class, 'session_id');
    }

    public function summaryAnswers(): HasMany
    {
        return $this->hasMany(SummaryAnswer::class, 'game_session_id');
    }
}
