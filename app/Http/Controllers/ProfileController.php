<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artist;
use App\Artwork;
use App\BidHistory;
use App\User;
use App\Orders;
use App\OrderItems;
use JWTAuth;
use SoapClient;
use Stevebauman\Location\Facades\Location;

class ProfileController extends Controller
{





    public function userDetails()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $user = User::find($user_id);

        return response()->json($user, 200);
    }

    public function biddingHistory()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $bid_history = Artwork::join("bidding_history", "artworks.id", "bidding_history.artwork_id")->where("bidding_history.user_id", $user_id)->orderBy("bidding_history.id", "desc")
            ->groupby("bidding_history.artwork_id")
            ->get();

        return response()->json($bid_history, 200);
    }

    public function myOrders()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $orders = Artwork::join("users", "users.id", "artworks.user_id")
            ->join("order_items", "artworks.id", "order_items.artwork_id")
            ->where("order_items.user_id", $user_id)
            ->orderBy("order_items.id", "desc")
            ->get();

        $paidOrders = array();
        foreach ($orders as $order) {
            $parentOrder = Orders::find($order->order_id);
            if ($parentOrder->status == 1) {
                array_push($paidOrders, $order);
            }
        }

        return response()->json($paidOrders, 200);
    }

    public function allOrders()
    {

        $orders = Artwork::join("users", "users.id", "artworks.user_id")
            ->join("order_items", "artworks.id", "order_items.artwork_id")
            ->orderBy("order_items.id", "desc")->get();



        $paidOrders = array();
        foreach ($orders as $order) {
            $parentOrder = Orders::find($order->order_id);

            if ($parentOrder) {
                if ($parentOrder->status == 1) {
                    array_push($paidOrders, $order);
                }
            }
        }

        return response()->json($paidOrders, 200);
    }

    public function myArtists()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $artists = Artist::where("user_id", $user_id)->orderBy("id", "desc")->get();

        return response()->json($artists, 200);
    }
}
