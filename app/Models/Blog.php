<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'title',
        'segment',
        'slug',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'sorting',
        'status',
        'type',
        'image',
        'is_activity',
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

    public function contents()
    {
        return $this->hasMany(Description::class,'data_id','id')
       // ->where('type','blog')
        ->where('reference_table','blogs')
        ->where('status','Active');
    }

    public function staffInfo()
    {
        return $this->hasOne(SystemLog::class,'data_id','id')
                ->join('admins','system_logs.user_id','=','admins.id')
                ->where('reference_table','blogs')
                ->orderBy('system_logs.id','asc');
    }

    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }

    public function mainCategory()
    {
        return $this->belongsTo(Category::class, 'category_id')->whereNull('deleted_at');
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id')->whereNull('deleted_at');
    }

    public function getImageAttribute($value)
    {
        return (!is_null($value)) ? config('app.url') . '/public/storage/' . $value : "";
    }
}
