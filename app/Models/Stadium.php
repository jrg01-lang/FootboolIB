<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stadium extends Model
{
    protected $table = 'stadiums';

    protected $fillable = ['name', 'address', 'location_id'];
    public function teams()
    {
        return $this->hasMany(Team::class);
    }
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
