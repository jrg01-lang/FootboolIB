<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matchday extends Model
{
    protected $fillable = ['day_of_reference'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
