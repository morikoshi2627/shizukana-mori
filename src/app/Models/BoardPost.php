<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BoardPost extends Model
{
    protected $fillable = [
        'category',
        'body',
        'display_name',
        'user_id',
        'status',
        'me_too_count',
    ];

    public function reactions()
{
    return $this->hasMany(BoardReaction::class);
}

}
