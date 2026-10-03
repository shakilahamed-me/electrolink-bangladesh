<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    protected $connection = 'mysql';

    protected $fillable = [
        'user_id',
        'account_holder_name',
        'account_number',
        'branch',
        'routing_number',
        'balance',
        'opening_balance',
        'account_type',
        'user_type',
        'status',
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

    public function adminInfo()
    {
        return $this->hasOne(Admin::class,'id','user_id');
    }
    public function sellerInfo()
    {
        return $this->hasOne(Seller::class,'id','user_id');
    }
    public function customerInfo()
    {
        return $this->hasOne(Customer::class,'id','user_id');
    }
}
