<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artwork;
use App\BidHistory;

class BiddingHistoryController extends Controller
{
    public function artwork_bids($artwork_id) {
    	$bid_history = Artwork::join("bidding_history", "bidding_history.artwork_id", "artworks.id")
    	->where("bidding_history.artwork_id", $artwork_id)
    	->orderBy("bidding_history.id", "desc")
    	->get();

    	return response()->json($bid_history, 200);
    }
}
