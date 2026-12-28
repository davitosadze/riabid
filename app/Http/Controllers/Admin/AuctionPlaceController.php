<?php

namespace App\Http\Controllers\Admin;

use App\Artwork;
use App\Auction;
use App\AuctionArtwork;
use App\AuctionArtworksOnFront;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuctionPlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $auctions = Auction::all();
        return view('admin.auction-places.index', compact('auctions'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $artworks = Artwork::all();
        return view("admin.auction-places.create", compact('artworks'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $auction = Auction::create([
            "name" => $request->get('name'),
            "address" => $request->get('address'),
            "date" => $request->get('date'),
            "description" => $request->get('description_ck'),
            "city" => $request->get('city'),
        ]);

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('auction-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/auction-files/" . $file;
            $auction->additional_file = $url;
            $auction->save();
        }

        if ($auction_image = $request->file('image')) {
            $auction->addMedia($auction_image)->toMediaCollection('auction-images');
        }
        $auction->artworks()->sync($request->get('artworks'));
        $auction->artworksOnFront()->sync($request->get('front-artworks'));

        return redirect('/admin/auction-places')->with('message', 'Auction Added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, Auction $auction_place)
    {

        $artworks = Artwork::all();
        $collection_artwork_ids = AuctionArtwork::where('auction_id', $auction_place->id)->pluck("artwork_id");
        $front_artwork_ids = AuctionArtworksOnFront::where('auction_id', $auction_place->id)->pluck("artwork_id");

        return view('admin.auction-places.edit', compact('auction_place', 'artworks', 'collection_artwork_ids', 'front_artwork_ids'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Auction $auction_place)
    {
        $auction_place->fill([
            "name" => $request->get('name'),
            "address" => $request->get('address'),
            "date" => $request->get('date'),
            "description" => $request->get('description_ck'),
            "city" => $request->get('city'),
        ])->save();

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('auction-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/auction-files/" . $file;
            $auction_place->additional_file = $url;
            $auction_place->save();
        }

        if ($auction_image = $request->file('image')) {
            $auction_place->clearMediaCollection('auction-images');
            $auction_place->addMedia($auction_image)->toMediaCollection('auction-images');
        }
        $auction_place->artworks()->sync($request->get('artworks'));
        $auction_place->artworksOnFront()->sync($request->get('front-artworks'));
        return redirect('/admin/auction-places')->with('message', 'Auction Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Auction $auction)
    {
        $auction->delete();
        return redirect('/admin/auction-places')->with('message', 'Auction Deleted!');
    }
}
