<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Description extends Model
{
    use HasFactory;
    
    protected $connection = 'mysql'; 


    protected $fillable = [
        'data_id',
        'reference_table',
        'details_segment',
        'type',
        'status',
    ];
}
