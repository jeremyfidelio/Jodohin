<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    /** @use HasFactory<\Database\Factories\ReportFactory> */
    use HasFactory;

    // reporter_id terisi lewat $user->reports()->create(), status diubah admin lewat Service
    protected $fillable = [
        'reported_id',
        'reason',
        'note',
    ];

    public function reporter(): BelongsTo {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reported(): BelongsTo {
        return $this->belongsTo(User::class, 'reported_id');
    }
}
