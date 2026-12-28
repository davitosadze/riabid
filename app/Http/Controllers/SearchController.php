<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
use App\Artwork;
use App\Artist;
use Stevebauman\Location\Facades\Location;
use App\User;
use Str;
use SoapClient;


class SearchController extends Controller
{


    public function search(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'keyword' => 'required'

        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        $keyword = strtolower($req->keyword);

        $array = array();


        $artworks =   Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where('artworks.title', 'like', "%{$keyword}%")
            ->orWhere('artists.display_name', 'like', "%{$keyword}%")
            ->orderBy("artworks.id", "desc")
            ->whereIn("sold_for", [0, NULL])
            ->where('is_sold', 0)
            ->get();
        $artists = Artist::where('display_name', 'like', "%{$keyword}%")->orderBy("id", "desc")->get();
        $gallery =  User::where("user_type", 2)->where('gallery_title', 'like', "%{$keyword}%")->orderBy("id", "desc")->get();


        foreach ($artists as $artist) {
            $artistArtworks = Artwork::where("artist_id", $artist->id)->count();
            if ($artistArtworks > 0) {
                $has_artwork = 1;
            } else {
                $has_artwork = 0;
            }
            $artist["display_name"] = Str::ucfirst($artist->display_name);
            $artist["has_artwork"] = $has_artwork;
        }




        $array["artworks"] = $artworks;
        $array["artists"] = $artists;
        $array["gallery"] = $gallery;

        return response()->json($array, 200);
    }
}
