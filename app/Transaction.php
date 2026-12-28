<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ["model_type", "model_id", "amount", "user_id", "status"];
}
