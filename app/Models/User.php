<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class User extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
        'name',
        'lastname',
        'dni',
        'phone',
        'email',
        'password',
        'role_id',
    ];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function name(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtoupper($value); }
        );
    }

    public function lastname(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtoupper($value); }
        );
    }

    public function email(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtolower($value); }
        );  
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
