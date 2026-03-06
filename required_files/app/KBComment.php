<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBComment extends Model
{
    protected $table = 'KB_comments';

    protected $fillable = [
        'post_id', 'user_id','comment'
    ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function post()
    {
        return $this->belongsTo('App\KBPost','post_id');
    }
}
