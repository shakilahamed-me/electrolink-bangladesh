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
        'email_optional',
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
        return storageFileUrl($value, 'frontend/images/favicon.png');
    }
    function getFaviconAttribute($value)
    {
        return storageFileUrl($value, 'frontend/images/favicon.png');
    }

    function getPortfolioUrlAttribute($value)
    {
        return storageFileUrl($value);
    }
}
