<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name'
    ];

    public function post() {

        return $this->BelongToMany(Post::class,'tag_posts','post_id','tag_id');
    }
}
