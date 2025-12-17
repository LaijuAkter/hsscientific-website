<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function getImageAttribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/products/' . $value) : url('/images/user.jpg');
        }
    }


    public function getImg2Attribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/products/' . $value) : null;
        }
    }

    public function getImg3Attribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/products/' . $value) : null;
        }
    }

    public function getImg4Attribute($value)
    {
        if (request()->is('*/update*')) {
            return $value;
        } else {
            return $value ? url('/public/images/products/' . $value) : null;
        }
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
}
