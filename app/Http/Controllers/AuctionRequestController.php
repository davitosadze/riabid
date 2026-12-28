<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\AuctionRequests;
use JWTAuth;
use App\Artwork;


class AuctionRequestController extends Controller
{

    public function index() {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $auction_requests = Artwork::join("auction_requests", "auction_requests.artwork_id", "artworks.id")
        ->where("auction_requests.user_id", $user_id)
        ->get();

        return reponse()->json($auction_requests, 200);
    }

    public function requestAuction($artwork_id) {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $request = new AuctionRequests();
        $request->user_id = $user_id;
        $request->artwork_id = $artwork_id;
        $request->save();

        return response()->json(["message" => "Request successfully sent"], 200);

    }

    public function cancelAuction($artwork_id) {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $request = AuctionRequests::where("user_id", $user_id)
        ->where("artwork_id", $artwork_id)
        ->delete();

        return response()->json(["message" => "Request successfully canceled"], 200);

    }

}
