<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artist;
use App\Artwork;
use App\Favorites;
use JWTAuth;
use Validator;
use SoapClient;
use Stevebauman\Location\Facades\Location;


class FavoriteController extends Controller
{


    public function index()
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $favorites = Artwork::join("favorites", "favorites.artwork_id", "artworks.id")
            ->join("artists", "artworks.artist_id", "artists.id")
            ->where("favorites.user_id", $user_id)
            ->select('artworks.id', 'artworks.title', "buy_it_now", "height", "width", "artist_id", "front_thumbnail", "request_price", "display_name")
            ->orderBy("favorites.id", "desc")->get();



        return response()->json($favorites, 200);
    }

    public function favoriteIds()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];
        $favorites = Favorites::where('user_id', $user_id)->pluck('artwork_id');
        return response()->json($favorites, 200);
    }

    public function insert($artwork_id)
    {


        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $favoriteCount = Favorites::where("user_id", $user_id)->where("artwork_id", $artwork_id);

        if ($favoriteCount->count() == 0) {
            $favorite = new Favorites();
            $favorite->artwork_id = $artwork_id;
            $favorite->user_id = $user_id;
            $favorite->save();
        } else {
            $favoriteCount->delete();
            return response()->json(["error" => "Artwork deleted from favorites"], 200);
        }




        return response()->json(["message" => "Item successfully added to favorites"], 200);
    }

    public function delete($artwork_id)
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $favorite = Favorites::where("user_id", $user_id)
            ->where("artwork_id", $artwork_id)
            ->delete();

        return response()->json(["message" => "Item successfully deleted from favorites"], 200);
    }
}
