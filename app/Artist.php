<?php

namespace App;

use App\ArtistBiography;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $table = "artists";

    protected $appends = ["has_artwork"];

    protected $fillable = [
        "given_name",
        "approved",
        "middle_name",
        "family_name",
        "display_name",
        "birth_year",
        "death_year",
        "avatar",
    ];




    public function artistBiography()
    {
        return $this->hasOne(ArtistBiography::class, 'artist_id', 'id');
    }

    public function getHasArtworkAttribute()
    {
        $artworks = Artwork::where("artist_id", $this->id)->count();
        if ($artworks) {
            return 1;
        } else {
            return 0;
        }
    }
}
