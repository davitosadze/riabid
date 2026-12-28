<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\BidHistory;
use App\Orders;
use App\Artwork;
use App\Bag;
use Log;
use App\OrderItems;

class EndAuction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    private $artwork_id;
    private $current_job;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($artwork_id, $current_job)
    {
        $this->artwork_id = $artwork_id;
        $this->current_job = $current_job;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $bid_history = BidHistory::where("artwork_id", $this->artwork_id)->orderBy('id', 'desc')->first();
        $artwork = Artwork::where("current_job", $this->current_job)->first();
        Log::error($bid_history);
        Log::error($artwork);

        if ($artwork === 0) {
            return 0;
        } else {

            $artwork->auction_status = 2;
            $artwork->winner = $bid_history->user_id;
            $artwork->artist_price = $bid_history->bid_amount;
            $artwork->buy_it_now = $bid_history->bid_amount + $bid_history->bid_amount * 0.30;
            $artwork->on_auction = 0;
            $artwork->start_time = null;
            $artwork->end_time = null;
            $artwork->save();

            $bag = new Bag();
            $bag->artwork_id = $artwork->id;
            $bag->user_id = $bid_history->user_id;
            $bag->is_auction = 1;
            $bag->save();


            // $order = new Orders();
            // $order->winner_id = $bid_history->user_id;
            // $order->user_id = $bid_history->user_id;

            // $order->artwork_id = $bid_history->artwork_id;
            // $order->winning_price = $artwork->current_bid;

            // $order->address = "TEST ADDRESS";
            // $order->subtotal = $artwork->current_bid;

            // $order->save();

            // $order_item = new OrderItems();
            // $order_item->user_id = $order->user_id;
            // $order_item->artwork_id = $bid_history->artwork_id;
            // $order_item->order_id = $order->id;
            // $order_item->save();



        }
    }
}
