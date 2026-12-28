<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Bag;
use App\Artwork;
use JWTAuth;
use Validator;
use App\User;
use App\Addresses;
use Stevebauman\Location\Facades\Location;
use SoapClient;


class BagController extends Controller
{


    public function index()
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $bag = Artwork::join("bag", "bag.artwork_id", "artworks.id")->where("bag.user_id", $user_id)->orderBy("bag.id", "desc")->get();

        $auction_artworks = Artwork::join("bag", "bag.artwork_id", "artworks.id")
            ->where("bag.user_id", $user_id)
            ->where("artworks.on_auction", 1)
            ->sum("current_bid");

        $user = User::find($user_id);
        $address = Addresses::find($user->default_address);

        $buy_now_artworks = Artwork::join("bag", "bag.artwork_id", "artworks.id")
            ->where("bag.user_id", $user_id)
            ->where("artworks.on_auction", 0)
            ->sum("buy_it_now");


        $sum = $auction_artworks + $buy_now_artworks;



        return response()->json(["bag" => $bag, "address" => $address, "total" => $sum], 200);
    }

    public function insert(Request $req, $artwork_id)
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];


        $check = Bag::where("artwork_id", $artwork_id)->where("user_id", $user_id)->count();
        if ($check != 0) {
            return response()->json(["error" => "Item already added to bag"], 403);
        }


        $bag = new Bag();
        $bag->artwork_id = $artwork_id;
        $bag->user_id = $user_id;
        $bag->is_gift = $req->is_gift;
        $bag->save();


        return response()->json(["message" => "Item successfully added to bag"], 200);
    }

    public function delete($item_id)
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        Bag::where("id", $item_id)
            ->delete();

        return response()->json(["message" => "Item successfully deleted from bag"], 200);
    }
}
