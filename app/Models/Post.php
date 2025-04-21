<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Post extends Model
{
    use HasFactory;

    protected $table = 'category';

    protected $fillable = [
        'category_name',
        'image',
        'parent_id',
        // other fillable fields
    ];


    protected $attributes = [
        'status' => null, // or 'pending' if you prefer
    ];

    public function mainCategory()
    {
        return $this->belongsTo(Category::class, 'mainctg_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'subctg_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'u_id');
    }




}
