<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RelationshipGoal extends Model
{
    //
    use HasFactory;

    protected $table = 'relationship_goals';
    protected $fillable = [
        'name'
    ];
    public function profiles(): HasMany{
        return $this->hasMany(Profile::class);
    }
}
