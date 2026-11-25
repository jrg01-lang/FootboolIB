<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = ['name'];

    public function people()
    {
        return $this->hasMany(Person::class, 'countrie_id');
    }

    public function provinces()
    {
        return $this->hasMany(Province::class, 'countrie_id');
    }
}
