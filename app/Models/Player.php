<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = [
        'person_id',
        'shirt_number',
        'nickname',
        'team_id',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class);
    }
}
