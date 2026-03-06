<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBLike extends Model
{
    protected $table = 'KB_likes';

    protected $fillable = [
        'post_id', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo('App\User','user_id');
    }

    public function post()
    {
        return $this->belongsTo('App\KBPost');
    }
}
