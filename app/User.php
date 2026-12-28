<?php

namespace App;

use App\CuratorBiography;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements JWTSubject
{
    use Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'lastname',
        'is_verified',
        'account_type',
        'user_type',
        'legal_image',
        'legal_number',
        "gallery_title",
        "gallery_description",
        "location",
        "address_1",
        "address_2",
        "country",
        "zip",
        "city",
        "phone",
        "angarishis_nomeri",
        "is_hidden",
        "google_id",
        "package_id"
    ];

    public function curatorBiography()
    {
        return $this->hasOne(CuratorBiography::class, 'curator_id', 'id');
    }

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'is_admin'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function addresses()
    {
        return $this->hasMany(Addresses::class, 'user_id');
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }
}
