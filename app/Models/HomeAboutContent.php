<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeAboutContent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sub_title',
        'title',
        'description',
        'button_text',
        'button_link',
        'feature_1_title',
        'feature_1_icon',
        'feature_2_title',
        'feature_2_icon',
        'feature_3_title',
        'feature_3_icon',
    ];

    public function images()
    {
        return $this->hasMany(HomeAboutImage::class, 'home_about_content_id')->orderBy('sorting', 'asc');
    }

    public function getFeature1IconAttribute($value)
    {
        return ($value && !str_contains($value, 'flaticon')) ? asset('storage/' . $value) : $value;
    }

    public function getFeature2IconAttribute($value)
    {
        return ($value && !str_contains($value, 'flaticon')) ? asset('storage/' . $value) : $value;
    }

    public function getFeature3IconAttribute($value)
    {
        return ($value && !str_contains($value, 'flaticon')) ? asset('storage/' . $value) : $value;
    }
}
