<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Interest extends Model
{
    //
    use HasFactory;

    protected $table = 'interests';

    protected $fillable = [
        'name'
    ];

    public function profiles(): BelongsToMany{
        return $this->belongsToMany(Profile::class);
    }
}
