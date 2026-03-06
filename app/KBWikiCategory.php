<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBWikiCategory extends Model
{
    protected $table = 'KB_wiki_categories';

    protected $fillable = [
         'category_name','color'
    ];

    public function wikis()
    {
        return $this->hasMany('App\KBWiki','category_id');
    }

}
