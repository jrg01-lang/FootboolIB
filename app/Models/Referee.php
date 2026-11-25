<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Referee extends Model
{
    protected $fillable = [
        'person_id',
        'shirt_number',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function events()
    {
        return $this->belongsToMany(Event::class);
    }
}
