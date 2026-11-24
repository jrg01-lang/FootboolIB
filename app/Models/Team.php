<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'stadium_id'];
    public function players()
    {
        return $this->hasMany(Player::class);
    }
    public function stadium()
    {
        return $this->belongsTo(Stadium::class);
    }
    public function homeEvents()
    {
        return $this->hasMany(Event::class, 'home_team_id');
    }
    public function awayEvents()
    {
        return $this->hasMany(Event::class, 'away_team_id');
    }
}
