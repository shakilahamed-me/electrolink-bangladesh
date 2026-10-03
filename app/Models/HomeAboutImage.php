<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HomeAboutImage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'home_about_content_id',
        'image',
        'sorting',
        'status',
    ];

    public function content()
    {
        return $this->belongsTo(HomeAboutContent::class, 'home_about_content_id');
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? asset('storage/' . $value) : "";
    }

    public function getImageUrlAttribute()
    {
        return $this->image;
    }
}
