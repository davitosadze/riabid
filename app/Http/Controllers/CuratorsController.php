<?php

namespace App\Http\Controllers;

use App\Artist;
use App\Artwork;
use App\User;
use Illuminate\Http\Request;
use Stevebauman\Location\Facades\Location;

class CuratorsController extends Controller
{


    public function curators()
    {
        $curator = User::with('curatorBiography')
            ->whereHas(
                'roles',
                function ($q) {
                    $q->where('name', 'Curator');
                }
            )
            ->get();
        return response()->json(["data" => ["curator" => $curator], "success" => true], 200);
    }

    public function curatorArtworks($curator_id)
    {
        // $artist = Artist::where('user_id', $curator_id)->first();

        $artworks = Artwork::where('is_curated', 1)
            ->where('curator_id', $curator_id)
            ->get();
        $curator = User::where('id', $curator_id)->with('curatorBiography')->first();



        return response()->json(["data" => ["curator" => $curator, "artworks" => $artworks], "success" => true], 200);
    }
}
