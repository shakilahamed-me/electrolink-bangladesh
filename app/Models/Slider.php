<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory;

    protected $connection = 'mysql';


    protected $fillable = [
        'title',
        'tagline',
        'caption',
        'description',
        'button_url',
        'button_text',
        'button_url2',
        'button_text2',
        'url_type',
        'status',
        'created_at',
        'slider'
    ];

    protected static function boot()
    {
        parent::boot();


        static::creating(function ($model) {
            $model->created_at = now();
        });


        static::updating(function ($model) {
            $model->updated_at = now();
        });
    }


    public function getSliderAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }
}
