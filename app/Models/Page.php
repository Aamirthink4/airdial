<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
	
	protected $table = 'pages';

    protected $fillable = [
        'title', 'slug', 'content', 'meta_title', 'meta_description', 'active', 'image','menu_id','top_image','bottom_image1','bottom_image2'
    ];
}
