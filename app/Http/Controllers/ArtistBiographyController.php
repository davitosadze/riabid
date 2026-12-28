<?php

namespace App\Http\Controllers;

use App\Artist;
use App\ArtistBiography;
use App\User;
use Illuminate\Http\Request;
use Validator;
use JWTAuth;

class ArtistBiographyController extends Controller
{
    public function biography($artist_id)
    {
        $biography = ArtistBiography::where('artist_id', $artist_id)->first();
        if (!$biography) {
            $biography["artist_name"] = Artist::find($artist_id)->display_name;
        }

        return response()->json($biography, 200);
    }

    public function myBiography()
    {
        $artist = Artist::where('user_id', $this->getUserId());

        if (!$artist->count()) {
            $biography["artist_name"] = User::find($this->getUserId())->name;
            return response()->json($biography, 200);
        }

        $artist = $artist->first();

        $biography = ArtistBiography::where('artist_id',  $artist->id)->first();
        if (!$biography) {
            $biography["artist_name"] = $artist->display_name;
        }

        return response()->json($biography, 200);
    }

    public function addBiography(Request $req)
    {

        $artist = Artist::where('user_id', $this->getUserId())->first();

        $biography = ArtistBiography::where('artist_id', $artist->id);
        if ($biography->count()) {
            return response()->json(["error" => "Biography already added"], 403);
        }

        $validator = Validator::make($req->all(), [
            'description' => 'required',
            'image' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }


        $biography = new ArtistBiography();
        $biography->description = $req->description;

        if ($req->hasFile("image")) {
            $req->image->store('artist-biography', 'public');
            $image = $req->image->hashName();
            $url = URL('/') . "/storage/artist-biography/" . $image;
            $biography->image = $url;
        }
        $biography->artist_id = $artist->id;
        $biography->save();

        return response()->json(["success" => "Biography successfully added"], 200);
    }

    public function editBiography(Request $req)
    {

        $artist = Artist::where('user_id', $this->getUserId())->first();

        $biography = ArtistBiography::where('artist_id', $artist->id);
        if (!$biography->count()) {
            return response()->json(["error" => "Biography not found"], 404);
        }

        $validator = Validator::make($req->all(), [
            'description' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        $biography = ArtistBiography::where("artist_id", $artist->id)->first();
        $biography->description = $req->description;

        if ($req->hasFile("image")) {
            $req->image->store('artist-biography', 'public');
            $image = $req->image->hashName();
            $url = URL('/') . "/storage/artist-biography/" . $image;
            $biography->image = $url;
        }
        $biography->artist_id = $artist->id;
        $biography->save();

        return response()->json(["success" => "Biography successfully updated"], 200);
    }

    public function getUserId()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        return $decoded["user_id"];
    }
}
