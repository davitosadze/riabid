<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CuratorBiography extends Model
{
    protected $table = "curator_biography";
    protected $fillable = ["curator_name", "curator_biography", "image", "curator_id", "twitter_link", "facebook_link", "instagram_link", "website"];

    public function curator()
    {
        return $this->belongsTo(User::class, 'curator_id');
    }
}
