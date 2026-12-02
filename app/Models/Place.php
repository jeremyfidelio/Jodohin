<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Place extends Model
{
    /** @use HasFactory<\Database\Factories\PlaceFactory> */
    use HasFactory;
    
    protected $table = 'places';

    protected $fillable = [
        'campus_id',
        'name',
        'address',
        'category'   
    ];

    public function campus() : BelongsTo {
        return $this->belongsTo(Campus::class);
    }

    public function meetups() : HasMany {
        return $this->hasMany(Meetup::class);
    }
}
