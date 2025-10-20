<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{

    use HasFactory;


    protected $fillable = [
        'title',
        'content',
        'status',
        'image',
        'category_id'
    ];

    public function tag() {

        return $this->BelongsToMany(Tag::class, 'tag_posts','post_id','tag_id');
    }

    public function category() {

        return $this->belongsTo(Category::class,'category_id','id');
    }
}
