<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artist;
use App\Artwork;
use Validator;
use JWTAuth;
use Stevebauman\Location\Facades\Location;
use SoapClient;
use Str;

class ArtistController extends Controller
{


    public function index()
    {

        $artists = Artist::where("approved", 1)
            ->get();


        $artistArr = array();
        foreach ($artists as $artist) {
            $object["id"] = $artist->id;
            $object["display_name"] = Str::ucfirst($artist->display_name);
            $object["approved"] = $artist->approved;
            $object["has_artwork"] = $artist->has_artwork;
            $object["privileged"] = $artist->privileged;

            array_push($artistArr, $object);
        }
        return response()->json($artistArr, 200);
    }

    public function artists()
    {
        $artists = Artist::orderBy("id", "desc")->get();
    }


    public function add_artist(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'display_name' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $artist = new Artist();
        $artist->user_id = $user_id;
        $artist->given_name = $request->given_name;
        $artist->middle_name = $request->middle_name;
        $artist->family_name = $request->family_name;
        $artist->display_name = $request->display_name;
        $artist->birth_year = $request->birth_year;
        $artist->death_year = $request->death_year;

        if ($request->hasFile("avatar")) {
            $request->avatar->store('artists', 'public');
            $avatar = $request->avatar->hashName();
            $artist->avatar = URL('/') . "/storage/artists/" . $avatar;
        } else {
            $artist->avatar = 0;
        }

        $artist->save();



        return response()->json(["success" => "Artist successfully created"], 200);
    }


    public function addHistory(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'history' => 'required',
            'artist_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $artist = Artist::find($req->artist_id);
        $artist->biography = $req->history;
        $artist->save();

        return response()->json(["success" => "Biography added successfully"], 200);
    }

    public function addCv(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'cv' => 'required',
            'artist_id' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        if ($req->hasFile("cv")) {
            $req->cv->store('cv', 'public');
            $cv = $req->cv->hashName();
            $url = URL('/') . "/storage/cv/" . $cv;
        }
        $artist = Artist::find($req->artist_id);
        $artist->cv_link = $url;
        $artist->save();

        return response()->json(["success" => "Cv added successfully"], 200);
    }



    public function artworks($artist_id)
    {
        $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.artist_id", $artist_id)
            ->get();


        return response()->json($artworks, 200);
    }

    public function artworks_paginated(Request $req, $artist_id)
    {

        $limit = $req->get('limit') ? $req->get('limit') : 20;

        $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.artist_id", $artist_id)
            ->where('is_sold', 0)
            ->paginate($limit);

        return response()->json($artworks, 200);
    }

    public function update_artist(Request $request, $artist_id)
    {
        $artist = Artist::find($artist_id);
        $artist->fill($request->all())->save();

        return response()->json(["success" => "Artist successfully updated"], 200);
    }


    public function delete_artist($artist_id)
    {
        Artist::find($artist_id)->delete();

        return response()->json(["success" => "Artist successfully deleted"], 200);
    }
}
