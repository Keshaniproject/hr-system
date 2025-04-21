<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';
    
    protected $fillable = [
        'office_name',
        'inventory_type',
        'inventory_name',
        'user_name',
        'quantity',
        'use_status',
    ];
}