<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsEvent extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'meta_description',
        'description',
        'sorting',
        'status',
        'date',
        'category',
        'type',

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


    public function staffInfo()
    {
        return $this->hasOne(SystemLog::class, 'data_id', 'id')
            ->join('admins', 'system_logs.user_id', '=', 'admins.id')
            ->where('reference_table', 'industries')
            ->orderBy('system_logs.id', 'asc');
    }

    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }

    public function getBigImageAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }
}
