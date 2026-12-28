<?php

namespace App\Http\Controllers;

use App\Artwork;
use App\Collection;
use Location;
use Illuminate\Http\Request;

class CollectionController extends Controller
{


    public function collections()
    {

        $collections = Collection::where('collection_type', Collection::COLLECTION_TYPE_SPECIAL)->with('artworks')->get();


        return response()->json($collections, 200);
    }

    public function collection($collection_id)
    {
        $collection = Collection::where('id', $collection_id)
            ->with('artworks')
            ->first();

        return response()->json($collection, 200);
    }

    public function artworkWithCollection()
    {
        $artworks = Artwork::whereHas('collection')->with('collection')->get();


        return response()->json($artworks);
    }
}
