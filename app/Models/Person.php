<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'countrie_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'countrie_id');
    }

    public function player()
    {
        return $this->hasOne(Player::class);
    }

    public function referee()
    {
        return $this->hasOne(Referee::class);
    }
}
