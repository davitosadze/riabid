<?php

namespace App;

use App\CollectionArtwork;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Collection extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        "collection_name",
        "image",
        "description",
        "collection_type",
        "date",
        "address",
        "collection_title",
        "website",
        "file",
        "description_2",
        "year",
        "author",
        "category",
        "twitter_link",
        "facebook_link",
        "instagram_link",
    ];

    const COLLECTION_TYPE_SPECIAL = 0;
    const COLLECTION_TYPE_GALLERY = 1;

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, 'collection_artworks', 'collection_id', 'artwork_id');
    }
}
