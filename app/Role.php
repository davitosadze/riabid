<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{

    protected $fillable = ["name", "guard_name", "parent_id", "parent_type"];

    public function permissions()
    {
        return $this->hasMany(Permission::class);
    }
}
