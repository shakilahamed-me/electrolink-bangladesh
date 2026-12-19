<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Solution extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    protected $fillable = [
        'category_id',
        'sub_category_id',
        'child_category_id',
        'title',
        'slug',
        'image',
        'description',
        'meta_title',
        'meta_description',
        'sorting',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
            if (is_null($model->sorting) || $model->sorting === '') {
                $model->sorting = 0;
            }
            if (empty($model->status)) {
                $model->status = 'Active';
            }
            if (empty($model->slug) && !empty($model->title)) {
                $model->slug = \Illuminate\Support\Str::slug($model->title);
            }
        });

        static::updating(function ($model) {
            $model->updated_at = now();
            if (is_null($model->sorting) || $model->sorting === '') {
                $model->sorting = 0;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id', 'id');
    }
    
    public function childCategory()
    {
        return $this->belongsTo(Category::class, 'child_category_id', 'id');
    }

    public function getImageAttribute($value)
    {
        return storageFileUrl($value);
    }
}
