<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artwork;
use App\BidHistory;
use Validator;
use Tymon\JWTAuth\Facades\JWTAuth;
use Str;
use Carbon\Carbon;
use App\Jobs\EndAuction;
use Stevebauman\Location\Facades\Location;

class BidController extends Controller
{




    public function bid(Request $request, $artwork_id)
    {

        $validator = Validator::make($request->all(), [
            'bid_amount' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }


        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];



        $artwork = Artwork::find($artwork_id);

        $bid_amount = $request->bid_amount;


        if ($artwork->current_bid >= $bid_amount || $artwork->current_bid + 50 >= $bid_amount) {
            return response()->json(["error" => "Bid amount is lower than minimum amount"], 403);
        }

        $artwork->bidders_count += 1;

        $end_date = Carbon::parse($artwork->end_time);
        $now = Carbon::now();
        $diff = $end_date->diffInSeconds($now);
        if ($diff <= 30) {
            $artwork->current_job = Str::random(5);
            $job = (new EndAuction($artwork->id, $artwork->current_job))->delay($diff);
            dispatch($job);
        }



        $artwork->current_bid = $bid_amount;
        $artwork->current_bidder = $user_id;
        // $artwork->buy_it_now = 2 * $bid_amount;
        $artwork->save();



        $bid_history = new BidHistory();
        $bid_history->bid_amount = $bid_amount;
        $bid_history->artwork_id = $artwork_id;
        $bid_history->user_id = $user_id;
        $bid_history->save();

        // return $diff;
        return response()->json(["success" => "bid successfully added"]);
    }
}
