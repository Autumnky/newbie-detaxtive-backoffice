<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SummaryAnswer extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $table = 'summary_answer';

    protected $fillable = [
        'game_session_id',
        'checklist_group_id',
        'snapshot',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(GameSession::class, 'game_session_id');
    }

    public function checklistGroup(): BelongsTo
    {
        return $this->belongsTo(ChecklistGroup::class, 'checklist_group_id');
    }
}
