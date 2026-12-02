<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'day', 
        'hour',
        'total_score',
        'count_score',
        'matchday_id',
        'matchday_day_of_reference',
        'team_id_away',
        'team_id_home',
        'goals_home',
        'goals_away',
    ];
    public function players()
    {
        return $this->belongsToMany(Player::class);
    }
    public function referees()
    {
        return $this->belongsToMany(Referee::class);
    }
    public function matchday()
    {
        return $this->belongsTo(Matchday::class);
    }
    public function homeTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_home');
    }
    public function awayTeam()
    {
        return $this->belongsTo(Team::class, 'team_id_away');
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
