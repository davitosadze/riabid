<?php

namespace App\Http\Controllers;

use App\Artist;
use Stevebauman\Location\Facades\Location;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{


    public function artworks()
    {

        $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.for_organization", 1)
            ->inRandomOrder()
            ->get();


        return response()->json(["success" => true, "data" => $artworks], 200);
    }
}
