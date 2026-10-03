<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;


    protected $fillable = [
        'id',
        'product_id',
        'variation_id',
        'image',
        'alt_name',
        'status',
        'updated_at'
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
    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";

    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    // ProductImage.php
    public function scopeActive($query)
        {
        return $query->where('status', 'Active')->whereNull('deleted_at');
        }

}
