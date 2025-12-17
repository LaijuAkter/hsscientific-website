<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getImageAttribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/categories/' . $value) : url('/images/user.jpg');
        }
    }

    public function parent()
    {
        return $this->hasOne(Category::class, 'id', 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

      public function subcategories()
    {
        return $this->hasMany(SubCategory::class);
    }


}
