<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBPost extends Model
{
    protected $table = 'KB_posts';

    protected $fillable = [
        'body', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function comments()
    {
        return $this->hasMany('App\KBComment','post_id');
    }

    public function likes()
    {
        return $this->hasMany('App\KBLike','post_id');
    }
}
