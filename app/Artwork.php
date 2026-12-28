<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Artist;
use Illuminate\Support\Optional;

class Artwork extends Model
{
    protected $table = "artworks";
    protected $fillable = [
        "id",
        "title",
        "artist_id",
        "image",
        "starting_bid",
        "current_bid",
        "bidders_count",
        "buy_it_now",
        "artist_price",
        "description",
        "start_time",
        "end_time",
        "product_type",
        "buying_format",
        "description",
        "year",
        "user_id",
        "images",
        "category_id",
        "height",
        "width",
        "depth",
        "units",
        "medium",
        "pride",
        "thumbnail",
        'request_price',
        'special',
        'gallery_user_id',
        'collection_id',
        'for_organization',
        'front_thumbnail',
        'nft_link',
        'is_trending',
        'is_featured',
        'is_curated',
        'curator_id',
        'sold_for',
        'lot_number'
    ];

    protected $appends = ["display_name", "gallery_name", "collection_id"];

    public function getDisplayNameAttribute()
    {
        $artist = Artist::find($this->artist_id);
        if ($artist) {
            return $artist->display_name;
        } else {
            return "";
        }
    }


    public function getGalleryNameAttribute()
    {
        $collection = $this->collections()->count();
        if ($collection) {
            return $this->collections()->first()->collection_name;
        } else {
            return "";
        }
    }

    public function getCollectionIdAttribute()
    {
        $collection = $this->collections()->count();
        if ($collection) {
            return $this->collections()->first()->id;
        } else {
            return "";
        }
    }

    public function getPrivilegedArtistAttribute()
    {
        $artist = Artist::find($this->artist_id);
        return $artist->privileged;
    }

    public function collection()
    {
        return $this->belongsTo(Collection::class, 'collection_id', 'id');
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class, 'collection_artworks', 'artwork_id', 'collection_id');
    }
}
