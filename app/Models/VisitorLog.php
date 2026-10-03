<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $appends = ['date_time'];

    protected $fillable = [
        'user_ip',
        'user_agent',
        'browser_name',
        'device_type',
        'platform_name',
        'platform_version',
        'country_name',
        'country_code',
        'region_name',
        'region_code',
        'zip_code',
        'iso_code',
        'postal_code',
        'latitude',
        'longitude',
        'metro_code',
        'is_bot',
        'visited_url',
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

    public function getDateTimeAttribute()
    {
        return date('d F, Y h:i A',strtotime($this->attributes['created_at']));
    }

}
