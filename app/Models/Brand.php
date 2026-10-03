<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 

    protected $fillable = [
        'name',
        'subtitle',
        'logo',
        'slug',
        'status',
        'sorting',
        'meta_title',
        'meta_keywords',
        'meta_description',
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


    function getUrlAttribute()
    {
        return route('dynamicUrl', ['slug' => $this->slug]);
    }

    public function getLogoAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }

}
