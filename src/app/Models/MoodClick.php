<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodClick extends Model
{
    protected $fillable = ['mood_definition_id', 'clicked_on', 'count'];
    protected $casts = ['clicked_on' => 'date'];  // 型変換（date → Carbon）日付として自然に扱える
}
