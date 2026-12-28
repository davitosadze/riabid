<?php

namespace App\Http\Controllers\Admin;

use App\Artwork;
use App\Collection;
use App\CollectionArtwork;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index()
    {
        $collections = Collection::all();
        return view("admin.collections.collections", compact("collections"));
    }

    public function add()
    {
        $artworks = Artwork::all();

        return view("admin.collections.add_collection", compact('artworks'));
    }

    public function store(Request $request)
    {

        $url = "";
        if ($request->hasFile("image")) {
            $request->image->store('collections', 'public');
            $image = $request->image->hashName();
            $url = URL('/') . "/storage/collections/" . $image;
        }

        $logoUrl = "";
        if ($request->hasFile("logo")) {
            $request->logo->store('collections', 'public');
            $logo = $request->logo->hashName();
            $logoUrl = URL('/') . "/storage/collections/" . $logo;
        }

        $collection = Collection::create([
            "collection_name" => $request->collection_name,
            "collection_title" => $request->collection_title,
            "website" => $request->website,
            "description_2" => $request->description_2_ck,
            "description" => $request->description_ck,
            "image" => $url,
            "logo" => $logoUrl,
            "date" => $request->date,
            "address" => $request->address,
            "collection_type" => $request->get('collection_type'),
            "instagram_link" => $request->get('instagram_link'),
            "facebook_link" => $request->get('facebook_link'),
            "twitter_link" => $request->get('twitter_link'),
            "year" => $request->get('year'),
            "author" => $request->get('author'),
            "category" => $request->get('category'),
        ]);

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('collection-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/collection-files/" . $file;
            $collection->file = $url;
        }

        if ($gallery_images = $request->file('gallery_images')) {
            foreach ($gallery_images as $image) {
                $collection->addMedia($image)->toMediaCollection('gallery-images');
            }
        }

        $collection->artworks()->sync($request->get('artworks'));


        return redirect('/admin/collections')->with('message', 'Collection Added!');
    }

    public function edit(Request $request, Collection $collection)
    {
        $artworks = Artwork::all();
        $collection_artwork_ids = CollectionArtwork::where('collection_id', $collection->id)->pluck("artwork_id");
        return view("admin.collections.edit_collection", compact("collection", "artworks", "collection_artwork_ids"));
    }

    public function update(Request $request, Collection $collection)
    {

        if ($request->hasFile("image")) {
            $request->image->store('collections', 'public');
            $image = $request->image->hashName();
            $url = URL('/') . "/storage/collections/" . $image;
            $collection->image = $url;
        }

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('collection-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/collection-files/" . $file;
            $collection->file = $url;
        }

        if ($gallery_images = $request->file('gallery_images')) {
            $collection->clearMediaCollection('gallery-images');
            foreach ($gallery_images as $image) {
                $collection->addMedia($image)->toMediaCollection('gallery-images');
            }
        }

        if ($request->hasFile("logo")) {
            $request->logo->store('collections', 'public');
            $logo = $request->logo->hashName();
            $logoUrl = URL('/') . "/storage/collections/" . $logo;
            $collection->logo = $logoUrl;
        }


        $collection->collection_name = $request->collection_name;
        $collection->description = $request->description_ck;
        $collection->date = $request->date;
        $collection->address = $request->address;
        $collection->artworks()->sync($request->get('artworks'));
        $collection->collection_type = $request->collection_type;
        $collection->website = $request->website;
        $collection->description_2 = $request->description_2_ck;
        $collection->collection_title = $request->collection_title;

        $collection->twitter_link = $request->twitter_link;
        $collection->facebook_link = $request->facebook_link;
        $collection->instagram_link = $request->instagram_link;
        $collection->year = $request->year;
        $collection->category = $request->category;
        $collection->author = $request->author;

        $collection->save();

        return redirect('/admin/collections')->with('message', 'Collection updated!');
    }

    public function delete(Collection $collection)
    {
        $collection->delete();
        return redirect('/admin/collections')->with('message', 'Collection deleted!');
    }
}
