<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use HasFactory;
	
	protected $table = 'home_sections';

    protected $fillable = [
        'heading',
        'sub_heading',
        'extra_titles',
        'titles',
        'descriptions',
        'type',
        'active',
        'images',
        'priority'
    ];

  
}
