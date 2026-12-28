<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Artwork;
use Str;
use App\Jobs\EndAuction;
use Carbon\Carbon;

class StartAuction implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $artwork_id;
    private $end_date;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($artwork_id, $end_date)
    {
        $this->artwork_id = $artwork_id;
        $this->end_date = $end_date;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $artwork = Artwork::find($this->artwork_id);
        $artwork->auction_status = 1;
        $artwork->current_bid = $artwork->buy_it_now;
        $artwork->buy_it_now += $artwork->buy_it_now;
        $artwork->current_job = Str::random(5);
        $artwork->save();

        $date = Carbon::parse($this->end_date);



        $job = (new EndAuction($this->artwork_id, $artwork->current_job))->delay($date);
        dispatch($job);
        
    }
}
