<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardReaction extends Model
{
 protected $fillable = [
        'board_post_id',
        'user_id',
        'session_id',
        'type',
    ];

    public function boardPost()
    {
        return $this->belongsTo(BoardPost::class);
    }
}