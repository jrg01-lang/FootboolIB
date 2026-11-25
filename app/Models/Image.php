<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = ['url', 'comment_id'];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
