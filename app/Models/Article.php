<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'excerpt',
        'content',
        'image',
        'category',
        'published_at',
        'is_published',
        'views'
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'is_published' => 'boolean'
    ];

    // Get time ago format
    public function getTimeAgoAttribute()
    {
        return $this->published_at ? $this->published_at->diffForHumans() : 'Belum dipublikasikan';
    }

    // Get truncated excerpt
    public function getShortExcerptAttribute()
    {
        return Str::limit($this->excerpt, 100, '...');
    }
}