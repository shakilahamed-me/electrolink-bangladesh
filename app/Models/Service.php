<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $connection = 'mysql';
    protected $fillable = [
        'title',
        'tag_line',
        'slug',
        'image',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'sorting',
        'status',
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
        return $this->hasMany(Description::class, 'data_id', 'id')
            ->where('reference_table', 'services')
            ->where('status', 'Active');
    }
    public function staffInfo()
    {
        return $this->hasOne(SystemLog::class, 'data_id', 'id')
            ->join('admins', 'system_logs.user_id', '=', 'admins.id')
            ->where('reference_table', 'services')
            ->orderBy('system_logs.id', 'asc');
    }

    public function getDateTimeAttribute()
    {
        return dateTime($this->attributes['created_at']);
    }

    public function getImageAttribute($value)
    {
        return $value ? asset('storage/' . $value) : null;
    }
}
