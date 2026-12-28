<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Carbon\Carbon;

class Auction extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = ["name", "date", "description", "address", "city", "additional_file"];
    protected $appends = ["date_formatted", "image"];


    public function getDateFormattedAttribute()
    {
        $formattedDate = Carbon::parse($this->date)->format('d F Y');
        return $formattedDate;
    }

    public function artworks()
    {
        return $this->belongsToMany(Artwork::class, "auction_artworks", "auction_id", "artwork_id");
    }

    public function artworksOnFront()
    {
        return $this->belongsToMany(Artwork::class, "auction_artworks_on_front", "auction_id", "artwork_id");
    }

    public function getImageAttribute()
    {
        $media = $this->getMedia('auction-images')->first();

        if ($media === null) {
            return null; // or handle the absence of media as needed
        }

        return $media->original_url;
    }
}
