<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BidHistory extends Model
{
    protected $table = "bidding_history";
    protected $fillable = ["bid_amount",
    "artwork_id",
    "user_id"
    ];
}
