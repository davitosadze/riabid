<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Collector extends Model
{
    protected $fillable = ["name", "gallery", "user_id", "package_id", "phone", "email", "status", "transaction_id"];

    public function package()
    {
        return $this->belongsTo(Package::class, "package_id");
    }

    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
