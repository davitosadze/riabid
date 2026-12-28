<?php

namespace App\Http\Controllers;

use App\Artwork;
use App\Collection;
use Illuminate\Http\Request;

class GalleryController extends Controller
{

    public function galleries()
    {
        $galleries = Collection::where('collection_type', Collection::COLLECTION_TYPE_GALLERY)->with('artworks')->get();


        return response()->json($galleries, 200);
    }

    public function gallery($collection_id)
    {

        $gallery = Collection::where('id', $collection_id)
            ->with(['artworks' => function ($query) {
                $query->where('is_sold', 0);
            }])
            ->first();
        $gallery["slider_images"] = $gallery->getMedia('gallery-images')->pluck('original_url');



        return response()->json($gallery, 200);
    }
}
