<?php

namespace Inovector\Mixpost\Models;

use Illuminate\Database\Eloquent\Model;

class PostCondition extends Model
{
    public $table = 'mixpost_post_conditions';

    protected $fillable = [
        'post_id',
        'metric',
        'operator',
        'value',
        'comment_text',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
