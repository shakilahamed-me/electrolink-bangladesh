<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Descriptor\Descriptor;

class Product extends Model
{
    use HasFactory;
    protected $connection = 'mysql';



    protected $fillable = [
        'unit_id',
        'category_id',
        'sub_category_id',
        'brand_id',
        'normal_category_id',
        'name',
        'slug',
        'tagline',
        'thumbnail',
        'catalog',
        'manual',
        'meta_title',
        'meta_key',
        'meta_description',
        'short_description',
        'availability',
        'has_discount',
        'discount',
        'discount_start_at',
        'discount_end_at',
        'has_size_variety',
        'has_color_variety',
        'is_special',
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


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function categoryOnOldId()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'id');
    }
    public function subCategoryOnOldId()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'old_id');
    }
    public function normalCategory()
    {
        return $this->belongsTo(Category::class, 'normal_category_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }


    public function purchaseDetails()
    {
        return $this->hasOne(PurchaseDetails::class, 'stock_id', 'id')->latestOfMany();
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function getThumbnailAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }

    public function getCatalogAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }

    public function getManualAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }

    public function setHasColorVarietyAttribute($value)
    {
        $this->attributes['has_color_variety'] = $value ?? 0;
    }

    public function setHasSizeVarietyAttribute($value)
    {
        $this->attributes['has_size_variety'] = $value ?? 0;
    }
    public function descriptions()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'description')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function features()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'features')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function specifications()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'specifications')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function includes()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'includes')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function accessories()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'accessories')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }
    public function downloads()
    {
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'products')
            ->where('type', 'downloads')
            ->where('status', 'Active')
            ->whereNull('deleted_at');
    }

    public function productImage()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'id');
    }

    public function productAttributes()
    {
        return $this->hasMany(ProductAttribute::class, 'product_id');
    }

    public function rating()
    {
        return $this->hasMany(ProductRating::class, 'product_id', 'id')
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->latest();
    }

    public function getCategoryNameAttribute()
    {
        return $this->normalCategory->name ?? $this->subCategory->name ?? $this->category->name ?? '';
    }

    public function getCategorySlugAttribute()
    {
        return $this->normalCategory->slug ?? $this->subCategory->slug ?? $this->category->slug ?? '';
    }

    public function getCategoryImageAttribute()
    {
        return $this->normalCategory->image ?? $this->subCategory->image ?? $this->category->image ?? '';
    }
}
