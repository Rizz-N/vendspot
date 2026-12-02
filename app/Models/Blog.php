<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $table = 'tbl_blog';
    protected $guarded = ['id'];
    protected $fillable = [
        'title',
        'thumb',
        'category',
        'desc',
        'content',
    ];
}
