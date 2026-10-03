<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 


    protected $fillable=[
        'name',
        'route',
        'status',
        'parent_id',
        'icon',
        'created_at',
        'description',
        'permission_name'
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


    public function parent()
    {
        return $this->belongsTo(Module::class, 'parent_id');
    }

    public function childrens()
    {
        return $this->hasMany(Module::class, 'parent_id');
    }
}
