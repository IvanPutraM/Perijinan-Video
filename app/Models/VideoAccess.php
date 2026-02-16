<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoAccess extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    protected $fillable = [
        'user_id',
        'video_id',
        'status',
        'start_time',
        'end_time'
    ];
}
