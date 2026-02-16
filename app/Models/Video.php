<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    public function videoAccesses()
    {
        return $this->hasMany(VideoAccess::class);
    }

    protected $fillable = [
        'title',
        'description',
        'video_url'
    ];
}
