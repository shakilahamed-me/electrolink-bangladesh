<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterMenu extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 


    protected $fillable = [
        'name',
        'target_url',
        'parent_id',
        'type',
        'sorting',
        'status',
        'status',
        'created_at'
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


    function parent()
    {
        return $this->belongsTo(FooterMenu::class, 'parent_id');
    }

    function childs()
    {
        return  $this->hasMany(FooterMenu::class, 'parent_id');
    }
}
