<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSectionSlide extends Model
{
    use HasFactory;
	
	protected $table = 'homepage_section_slides';

    protected $fillable = [
        'homepage_section_id',
        'image',
        'title',
		'description',
		'link',
    ];

    public function homepageSection()
    {
        return $this->belongsTo(HomepageSection::class);
    }
}
