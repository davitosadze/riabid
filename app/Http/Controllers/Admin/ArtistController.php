<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Artist;
use App\ArtistBiography;
use App\Artwork;


class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::orderBy('id', 'desc')->get();
        return view('admin.artists.artists', compact('artists'));
    }

    public function add()
    {
        return view('admin.artists.add_artist');
    }

    public function insert(Request $request)
    {

        $artist = new Artist();
        $artist->user_id = 0;
        $artist->given_name = $request->given_name;
        $artist->middle_name = $request->middle_name;
        $artist->family_name = $request->family_name;
        $artist->display_name = $request->display_name;
        $artist->birth_year = $request->birth_year;
        $artist->death_year = $request->death_year;
        $artist->approved = 1;

        if ($request->hasFile("avatar")) {
            $request->avatar->store('artists', 'public');
            $avatar = $request->avatar->hashName();
            $url = URL('/') . "/storage/artists/" . $avatar;
            $artist->avatar = $url;
        } else {
            $artist->avatar = 0;
        }
        $artist->save();

        return redirect('/admin/artists')->with('message', 'Artist successfully added!');
    }

    public function edit($artist_id)
    {
        $artist = Artist::find($artist_id);
        return view('admin.artists.edit_artist', compact('artist'));
    }

    public function approve($artist_id)
    {
        $artist = Artist::find($artist_id);
        $artist->approved = 1;
        $artist->save();

        return redirect('/admin/artists')->with('message', 'Artist successfully approved!');
    }

    public function update(Request $request, $artist_id)
    {


        $artist = Artist::find($artist_id);
        if (is_null($artist)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {
            $artist->given_name = $request->given_name;
            $artist->middle_name = $request->middle_name;
            $artist->family_name = $request->family_name;
            $artist->display_name = $request->display_name;
            $artist->birth_year = $request->birth_year;
            $artist->death_year = $request->death_year;
            $artist->privileged = $request->privileged;
            $artist->approved = 1;

            if ($request->hasFile("avatar")) {
                $request->avatar->store('artists', 'public');
                $avatar = $request->avatar->hashName();
                $url = URL('/') . "/storage/artists/" . $avatar;
                $artist->avatar = $url;
            }

            $artist->save();
            if ($artist->artistBiography()->count()) {
                $biography =  $artist->artistBiography;
                $biography->description = $request->artist_description;
                $biography->save();
            } else {
                $biography = ArtistBiography::create([
                    'artist_id' => $artist_id,
                    'description' => $request->artist_description
                ]);
            }

            if ($request->hasFile('artist_image')) {
                $request->artist_image->store('artists', 'public');
                $artist_image = $request->artist_image->hashName();
                $url = URL('/') . "/storage/artists/" . $artist_image;
                $biography->image = $url;
                $biography->save();
            }

            return redirect('/admin/artists')->with('message', 'Artist successfully updated!');
        }
    }

   public function delete($artist_id)
    {
        $artworks = Artwork::where('artist_id', $artist_id)->delete();
        Artist::find($artist_id)->delete();
        return redirect('/admin/artists')->with('message', 'Artist successfully deleted!');
    }
}
