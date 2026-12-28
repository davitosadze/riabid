<?php

namespace App\Http\Controllers;

use App\Auction;
use App\Http\Resources\AuctionsResource;
use App\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AuctionPlaceController extends Controller
{
    public function auctions()
    {
        $upcoming = Auction::whereDate("date", ">=", Carbon::today())->get();
        $previous = Auction::whereDate("date", "<", Carbon::today())->orderBy("date", 'desc')->with('artworks')->get();

        $auctions["upcoming"] = $upcoming;
        $auctions["previous"] = $previous;

        return response()->json($auctions, 200);
    }

    public function mainAuction()
    {
        $settings = Setting::find(1);
        $auction = Auction::where('id', $settings->auction_id)->with('artworksOnFront')->first();
        if ($auction) {
            return response()->json($auction, 200);
        } else {
            return response()->json(["message" => "Not Found"], 403);
        }
    }

    public function previousAuctions(Request $request)
    {
        $auctions = Auction::whereDate("date", "<", Carbon::today())->orderBy('id', 'desc')->get();

        $limit = $request->get('limit') ? $request->get('limit') : 6;

        $auctions->transform(function ($auction) use ($limit) {

            $auction->artworks = $auction->artworks()->inRandomOrder()->paginate($limit);
            return $auction;
        });
        return response()->json($auctions, 200);
    }

    public function auction(Request $request, Auction $auction)
    {
        $query = $auction->where('id', $auction->id)->with(['artworks' => function ($query) use ($request) {
            if ($request->has('price')) {
                $direction = $request->input('buy_it_now') === 'asc' ? 'asc' : 'desc';
                $query->orderBy('buy_it_now', $direction);
            }

            if ($request->has('id')) {
                $direction = $request->input('id') === 'asc' ? 'asc' : 'desc';
                $query->orderBy('id', $direction);
            }
        }]);

        $current = $query->get();
        $upcoming = Auction::whereDate("date", ">=", Carbon::today())->get();
        $previous = Auction::whereDate("date", "<", Carbon::today())->get();
        $auctions["current"] = $current;
        $auctions["upcoming"] = $upcoming;
        $auctions["previous"] = $previous;

        return response()->json($auctions, 200);
    }
}
