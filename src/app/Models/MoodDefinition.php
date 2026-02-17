<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodDefinition extends Model
{
    protected $fillable = ['key', 'label', 'sort_order', 'is_active'];
}
