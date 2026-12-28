<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artwork;
use App\Artist;
use Stevebauman\Location\Facades\Location;
use SoapClient;

class AuctionController extends Controller
{



    public function index()
    {
        $auctions = Artist::join("artworks", "artworks.artist_id", "=", "artists.id")
            ->orderBy("artworks.id", 'desc')
            ->where("artworks.on_auction", 1)
            ->get();


        return response()->json($auctions, 200);
    }
}
