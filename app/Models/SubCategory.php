<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getImageAttribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/sub_categories/' . $value) : url('/images/user.jpg');
        }
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');   
    }

  public function products()
{
    return $this->hasMany(Product::class, 'sub_category_id');
}

}
