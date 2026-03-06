<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class KBWikiFile extends Model
{
    protected $table = 'KB_wiki_files';

    protected $fillable = [
        'file_name','wiki_id'
   ];

    public function wiki()
    {
        return $this->belongsTo('App\KBWiki','wiki_id');
    }

}
