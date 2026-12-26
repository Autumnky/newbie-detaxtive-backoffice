<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameSetting extends Model
{
    public const CREATED_AT = null;

    protected $table = 'game_settings';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'cheat_sheet_image_url',
    ];
}
