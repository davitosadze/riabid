<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Orders;
use App\User;
use App\OrderItems;
use App\Addresses;
use App\Artwork;
use App\Artist;

class OrderController extends Controller
{

    public function index() {
        $orders = User::join("orders", "orders.user_id", "users.id")->orderBy("orders.id", "desc")->get();
        return view("admin.orders.orders", compact('orders'));
    }

    public function details($order_id) {

        $order = User::join("orders", "orders.user_id", "users.id")
        ->where("orders.id", $order_id)
        ->first();

        $address = Addresses::find($order->address);

        $order_items = Artwork::join("order_items", "order_items.artwork_id", "artworks.id")
        ->where("order_items.order_id", $order_id)
        ->get();

        return view("admin.orders.details", compact("order_items", "order", "address"));
    }

}
