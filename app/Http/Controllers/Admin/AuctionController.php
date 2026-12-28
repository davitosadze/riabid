<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Artwork;
use App\Jobs\StartAuction;
use Carbon\Carbon;
use App\AuctionRequests;
use App\BidHistory;

class AuctionController extends Controller
{
    public function index($artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        return view("admin.auction.make_auction", compact('artwork'));
    }

    public function make_auction(Request $req, $artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        $artwork->start_time = $req->start_date;
        $artwork->on_auction = 1;

        $artwork->end_time = $req->end_date;
        $artwork->current_bid = $artwork->buy_it_now * 0.4;
        $artwork->save();


        $date = Carbon::parse($req->start_date);

        $job = (new StartAuction($artwork_id, $req->end_date))->delay($date);
        dispatch($job);

        return redirect('/admin/artworks')->with('message', 'Artwork successfully added to auction!');
    }

    public function edit_auction($artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        return view("admin.auction.edit_auction", compact('artwork'));
    }

    public function update_auction(Request $req, $artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        $artwork->start_time = $req->start_date;
        $artwork->on_auction = 1;
        $artwork->end_time = $req->end_date;
        $artwork->save();

        return redirect('/admin/artworks')->with('message', 'Auction successfully updated!');
    }

    public function disable_auction($artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        $artwork->start_time = null;
        $artwork->end_time = null;
        $artwork->on_auction = 0;
        $artwork->current_bid = 0;
        $artwork->save();

        BidHistory::where("artwork_id", $artwork_id)->delete();

        return redirect('/admin/artworks')->with('message', 'Auction successfully disabled!');
    }

    public function auctionRequests()
    {
        $auction_requests = Artwork::join("auction_requests", "auction_requests.artwork_id", "artworks.id")
            ->join("users", "users.id", "auction_requests.user_id")
            ->select("users.email", "auction_requests.id", "artworks.title")
            ->where("auction_requests.status", 0)
            ->get();

        return view("admin.auction.requests", compact('auction_requests'));
    }


    public function approve($request_id)
    {
        $request = AuctionRequests::find($request_id);
        $request->status = 1;
        $request->save();

        return redirect('/admin/auctions')->with('message', 'Auction successfully approved!');
    }

    public function decline($request_id)
    {
        $request = AuctionRequests::find($request_id);
        $request->status = 2;
        $request->save();

        return redirect('/admin/auctions')->with('message', 'Auction successfully declined!');
    }
}
