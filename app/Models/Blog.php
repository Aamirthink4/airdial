<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_category_id',
        'publish_date',
        'title',
        'short_description',
        'content',
        'image',
        'slug',
        'meta_title',
        'meta_description',
        'keywords',
        'schema',
        'active'
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }
}
