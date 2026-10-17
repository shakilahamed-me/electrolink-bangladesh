<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $connection = 'mysql';



    protected $fillable = [
        'name',
        'slug',
        'image',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'tagline',
        'description',
        'parent_id',
        'type',
        'status',
        'created_at',
        'module',
        'sorting'
    ];

    protected $appends = ['url'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = now();
            if (is_null($model->sorting) || $model->sorting === '') {
                $model->sorting = 0;
            }
            if (empty($model->slug) && !empty($model->name)) {
                $model->slug = \Illuminate\Support\Str::slug($model->name);
            }
        });

        static::updating(function ($model) {
            $model->updated_at = now();
            if (is_null($model->sorting) || $model->sorting === '') {
                $model->sorting = 0;
            }
        });
    }


    // Parent Category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // All children
    public function childs()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Direct sub categories
    public function subcategories()
    {
        return $this->childs()->where('type', 'Sub');
    }

    // Subsub categories
    public function childCategories()
    {
        return $this->childs()->where('type', 'Child');
    }


    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function industries()
    {
        return $this->hasMany(Industry::class);
    }

    public function solutions()
    {
        return $this->hasMany(Solution::class);
    }

    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    function getUrlAttribute()
    {
        return route('dynamicUrl', ['slug' => $this->slug]);
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }
}
