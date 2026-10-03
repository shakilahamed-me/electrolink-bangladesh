<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable, HasFactory, HasRoles;
    protected $connection = 'mysql';
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'photo',
        'created_at',
        'status',
        'password',
        'role_id',
        'address',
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

    function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }
    function getPhotoAttribute($value)
    {
        return (!is_null($value)) ? env("APP_URL") . '/public/storage/' . $value : "";
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }
}
