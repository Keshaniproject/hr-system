<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $table = 'images';
    protected $fillable = ['subcategory_id', 'filename'];


    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }


    public function images()
    {
        return $this->hasMany(Image::class, 'subcategory_id');
    }
}