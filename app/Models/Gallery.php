<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'image',
        'description',
        'activity_date', // Tambahkan ini
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}