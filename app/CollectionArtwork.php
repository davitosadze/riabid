<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CollectionArtwork extends Pivot
{
    protected $table = "collection_artworks";
    protected $fillable = [
        "collection_id",
        "artwork_id"
    ];
}
