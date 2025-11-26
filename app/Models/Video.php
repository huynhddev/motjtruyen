<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $table = 'videos';

    protected $fillable = [
        'title',
        'video_youtube_id',
        'playlist_youtube_id',
        'from_chapter',
        'to_chapter',
        'is_uploaded',
    ];
}
