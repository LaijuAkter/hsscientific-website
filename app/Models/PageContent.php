<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PageContent extends Model
{
    use HasFactory;

    protected $guarded = [];
    // protected $fillable = [
    //     'page_id',
    //     'page_name',
    //     'para_title',
    //     'detail',
    //     'image',
    //     'pdf_link',
    //     'image_only',
    //     ];



    public function getImageAttribute($value)
    {
        if (request()->is('/update')) {
            return $value;
        } else {
            // return $value ? url('/public/page_content/' . $value) : url('/images/user.jpg');
            return $value ? url('/public/images/page_content/' . $value) : '';
        }
    }

    public function page(){
        return $this-> belongsTo(Page::class,'page_id'); 
    }


}
