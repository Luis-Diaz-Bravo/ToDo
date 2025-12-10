<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToDo extends Model
{
    protected $fillable = ['description', 'user_id', 'completed'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
