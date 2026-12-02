<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campus extends Model
{
    /** @use HasFactory<\Database\Factories\CampusFactory> */
    use HasFactory;

    protected $table = 'campuses';
    protected $fillable = [
        'name',
        'city',
        'lat',
        'lng'
    ];

    public function places(): HasMany{
        return $this->hasMany(Place::class);
    }

    public function profiles(): HasMany {
        return $this->hasMany(Profile::class);
    }

    protected function casts(): array
    {
        return [
            'lat' => 'decimal:7',
            'lng' => 'decimal:7',
        ];
    }
}
