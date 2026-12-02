<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Swipe extends Model
{
    /** @use HasFactory<\Database\Factories\SwipeFactory> */
    use HasFactory;

    protected $table = 'swipes';

    protected $fillable = [
        'type',
        'target_id'
    ];

    public function swiper(): BelongsTo{
        return $this->belongsTo(User::class, 'swiper_id');
    }

    public function target(): BelongsTo{
        return $this->belongsTo(User::class, 'target_id');
    }
}
