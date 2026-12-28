<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Bag;
use App\OrderItems;
use App\Artwork;
use App\Orders;
use App\Addresses;
use App\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Validator;
use Stevebauman\Location\Facades\Location;
use SoapClient;



class OrderController extends Controller
{


    public function createOrder(Request $req)
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $bag_items = Bag::where("user_id", $user_id)->get();

        $order_subtotal = 0;
        foreach ($bag_items as $item) {

            $artwork = Artwork::find($item->artwork_id);
            if ($artwork) {
                if ($artwork->on_auction) {
                    $order_subtotal += $artwork->current_bid;
                } else {
                    $order_subtotal += $artwork->buy_it_now;
                }
            }
        }

        $shipping_price = 0;
        if ($req->shipping) {
            $shipping_price += 70;
        }

        $order = new Orders();
        $order->subtotal = $order_subtotal + $shipping_price;
        // $order->address = $req->address_id;

        $user = User::find($user_id);
        foreach ($user->addresses as $userAddress) {
            $userAddress->update(['is_default' => 0]);
        }

        $address = Addresses::create([
            'full_name' => $req->full_name,
            'is_default' => 1,
            'state' => $req->state,
            'zip' => $req->zip,
            'address_1' => $req->address_1,
            'country' => $req->country,
            'city' => $req->city,
            'mobile' => $req->mobile,
            'address_2' => $req->address_2,
            'user_id' => $user_id,
        ]);

        $order->user_id = $user_id;
        $order->address = $address->id;
        $order->shipping_price = $shipping_price;
        $order->ip = $_SERVER['REMOTE_ADDR'];
        $order->save();


        foreach ($bag_items as $item) {
            $order_item = new OrderItems();
            $order_item->user_id = $user_id;
            $order_item->artwork_id = $item->artwork_id;
            $order_item->is_gift = $item->is_gift;

            $artwork = Artwork::find($item->artwork_id);
            if ($artwork) {
                if ($artwork->on_auction) {
                    $order_item->price = $artwork->current_bid;
                } else {
                    $order_item->price = $artwork->buy_it_now;
                }
            }

            $order_item->order_id = $order->id;
            $order_item->save();
        }
        Bag::where("user_id", $user_id)->delete();

        return response()->json(["success" => "Order successfully created", "order_id" => $order->id], 200);
    }


    public function orders()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $orders = Orders::where("user_id", $user_id)->orderBy("id", "desc")->get();

        return response()->json($orders, 200);
    }

    public function orderItems($order_id)
    {
        $order_items = Artwork::join("order_items", "order_items.artwork_id", "artworks.id")
            ->where("order_items.order_id", $order_id)
            ->get();

        return response()->json($order_items, 200);
    }
}
