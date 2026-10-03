<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    use HasFactory;
    protected $connection = 'mysql';


    protected $fillable = [
        'product_id',
        'attribute_name',
        'attribute_value',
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

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
