<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    use HasFactory;

    protected $table = 'chapters';

    protected $fillable = [
        'comic_id',
        'title',
        'youtube_part',
        'content',
        'slug',
        'chapter_number',
        'source_url',
        'is_crawler',
        'crawler_page',
        'part_youtube',
    ];

    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }
}
