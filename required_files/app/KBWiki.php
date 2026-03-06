<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBWiki extends Model
{
    protected $table = 'KB_wikis';

    protected $fillable = [
        'title','article','user_id','category_id'
   ];

    public function user()
    {
        return $this->belongsTo('App\User');
    }

    public function category()
    {
        return $this->belongsTo('App\KBWikiCategory','category_id');
    }

    public function files()
    {
        return $this->hasMany('App\KBWikiFile','wiki_id');
    }
}
