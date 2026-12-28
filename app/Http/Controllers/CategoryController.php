<?php

namespace App\Http\Controllers;

use App\Artwork;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

class CategoryController extends Controller
{


    public function getArtworksByCategory(Request $request, $category_id)
    {
        $limit = $request->get('limit') ? $request->get('limit') : 6;

        if ($category_id == "trending") {
            $artworks = Artwork::where('is_trending', 1)->where('is_sold', 0)->inRandomOrder()->paginate($limit);
        } elseif ($category_id == "featured") {
            $artworks = Artwork::where('is_featured', 1)->where('is_sold', 0)->inRandomOrder()->paginate($limit);
        } else {
            $artworks = Artwork::where('category_id', $category_id)->where('is_sold', 0)->inRandomOrder()->paginate($limit);
        }


        return response()->json($artworks, 200);
    }
}
