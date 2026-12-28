<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Addresses extends Model
{
    protected $table = "addresses";
    protected $fillable = [
        "address_1",
        "address_2",
        "state",
        "zip",
        "country",
        "city",
        "user_id",
        "full_name",
        "mobile",
        "iban"
    ];
}
