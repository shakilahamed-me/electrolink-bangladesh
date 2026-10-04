<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteInfo extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table = "site_infos";


    protected $fillable = [
        'name',
        'address',
        'phone',
        'whatsapp_number',
        'email',
        'logo',
        'favicon',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
        'pinterest_url',
        'youtube_url',
        'footer_content',
        'portfolio_url',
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


    function getLogoAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }
    function getFaviconAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }

    function getPortfolioUrlAttribute($value)
    {
        if (empty($value)) return "";
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }
        if (request()->getHost() == '127.0.0.1' || request()->getHost() == 'localhost') {
            return asset('storage/' . $value);
        }
        return env("APP_URL") . '/public/storage/' . $value;
    }
}
