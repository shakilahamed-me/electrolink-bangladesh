<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
    use HasFactory;

    protected $connection = 'mysql';

    protected $fillable = [
        'inquiry_category', 'contact_name', 'contact_company', 'contact_department', 'contact_telephone', 'contact_email', 'contact_country', 'contact_subject', 'inquiry_message', 'status',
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
}
