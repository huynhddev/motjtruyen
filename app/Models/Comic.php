<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    use HasFactory;

    protected $table = 'comics';

    protected $fillable = [
        'title',
        'slug',
        'author',
        'description',
        'status',
        'cover_image',
        'source',
        'source_url',
        'youtube_title',
    ];

    public function chapters()
    {
        return $this->hasMany(Chapter::class);
    }
}
