<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;
	
	protected $table = 'homepage_sections';

    protected $fillable = [
        'heading',
        'type',
        'active',
        'content',
        'priority',
        'image'
    ];

    public function slides()
    {
        return $this->hasMany(HomepageSectionSlide::class);
    }
}
