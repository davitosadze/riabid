<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ArtistBiography extends Model
{
    protected $table = "artist_biography";

    protected $appends = ["artist_name"];

    public function artist() {
        return $this->belongsTo(Artist::class);
    }
    
    public function getArtistNameAttribute() {
        $artist = Artist::find($this->artist_id);
        return $artist->display_name;
    }
}
