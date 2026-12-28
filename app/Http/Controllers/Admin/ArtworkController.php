<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Artwork;
use App\Artist;
use App\Collection;
use App\User;

class ArtworkController extends Controller
{
    public function index()
    {
        $artworks = Artist::join("artworks", "artworks.artist_id", "=", "artists.id")->orderBy("artworks.id", 'desc')->get();
        return view('admin.artworks.artworks', compact('artworks'));
    }

    public function edit($artwork_id)
    {

        $artists = Artist::all();
        $collections = Collection::all();

        $artwork = Artist::join("artworks", "artworks.artist_id", "=", "artists.id")
            ->where("artworks.id", $artwork_id)
            ->orderBy("artworks.id", 'desc')->first();

        $curators = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Curator');
            }
        )
            ->get();

        return view("admin.artworks.edit_artwork", compact('artwork', 'artists', 'collections', 'curators'));
    }

    public function add()
    {
        $artists = Artist::all();
        $collections = Collection::all();
        return view("admin.artworks.add_artwork", compact('artists', 'collections'));
    }

    public function insert(Request $request)
    {
        $data = $request->all();

        $images = $request->images; // collection
        $main_link = "";

        $image_array = array();
        foreach ($images as $image) {

            $uploadSuccess = $image->store("artworks", "public");
            $filename = $image->hashName();

            $model["url"] = URL('/') . "/storage/artworks/" . $filename;
            $main_link = URL('/') . "/storage/artworks/" . $filename;
            array_push($image_array, $model);
        }
        $description = $request->page_description;

        Artwork::create(array_merge($data, ['image' => $main_link, 'description' => $description, "images" => json_encode($image_array), 'user_id' => 0]));

        return redirect('/admin/artworks')->with('message', 'Artwork successfully added!');
    }

    public function update(Request $req, $artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        $data = $req->all();
        if (is_null($artwork)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {

            if ($req->hasFile("image")) {
                $req->image->store('artworks', 'public');
                $image = $req->image->hashName();
                $url = URL('/') . "/storage/artworks/" . $image;
            } else {
                $url = $artwork->image;
            }
            $description = $req->page_description;
            $is_featured = $req->is_featured == "on" ? 1 : 0;
            $is_trending = $req->is_trending == "on" ? 1 : 0;
            $is_curated = $req->is_curated == "on" ? 1 : 0;

            $artwork->update(array_merge($data, ['image' => $url, 'description' => $description, 'is_featured' => $is_featured, 'is_curated' => $is_curated, 'is_trending' => $is_trending]));
            return redirect('/admin/artworks')->with('message', 'Artwork successfully updated!');
        }
    }

    public function makeSpecial($artwork_id)
    {
        $artwork = Artwork::find($artwork_id);
        if ($artwork->special) {
            $artwork->special = 0;
        } else {
            $artwork->special = 1;
        }
        $artwork->save();
        return redirect('/admin/artworks')->with('message', 'Artwork type successfully changed!');
    }

    public function makeSold(Request $req, Artwork $artwork)
    {
        if ($req->is_sold == "on") {
            $is_sold = 1;
        } else {
            $is_sold = 0;
        }
        $artwork->is_sold = $is_sold;
        $artwork->save();
        return redirect()->back()->with('message', 'Artwork successfully updated!');
    }

    public function forOrganization(Artwork $artwork)
    {

        if ($artwork->for_organization) {
            $artwork->for_organization = 0;
        } else {
            $artwork->for_organization = 1;
        }
        $artwork->save();
        return redirect()->back()->with('message', 'Artwork successfully updated!');
    }

    public function addToGallery(Artwork $artwork)
    {
        if ($artwork->gallery_user_id) {
            $artwork->gallery_user_id = 0;
        } else {
            $artwork->gallery_user_id = 580;
        }

        $artwork->save();
        return redirect()->back()->with('message', 'Artwork successfully updated!');
    }

    public function delete($artwork_id)
    {
        Artwork::find($artwork_id)->delete();
        return redirect('/admin/artworks')->with('message', 'Artwork successfully deleted!');
    }
}
