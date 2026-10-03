<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

     protected $connection = 'mysql';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'sorting',
        'status',
        'type',
        'image',
    ];

    protected $appends = ['date_time'];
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


    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }
}
