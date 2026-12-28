<?php

namespace App\Http\Controllers\Admin;

use App\Artwork;
use App\Auction;
use App\CoverImage;
use App\Http\Controllers\Controller;
use App\MainArtwork;
use App\PageContent;
use App\Setting;
use App\User;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $cover_images = CoverImage::all();
        $pages = PageContent::all();
        $auctions = Auction::all();
        $curators = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Curator');
            }
        )
            ->get();
        $setting = Setting::find(1);
        $artworks = Artwork::all();
        $mainArtworks = MainArtwork::all();
        return view("admin.settings.index", compact("cover_images", "pages", "curators", "setting", "auctions", "artworks", "mainArtworks"));
    }

    public function update(Request $request)
    {
        $setting = Setting::find(1);
        $setting->main_page_curator_id = $request->get('curator_id');
        $setting->auction_id = $request->get('auction_id');
        $setting->save();

        return redirect()->back()->with('message', "Updated");
    }

    public function updateMainArtworks(Request $request)
    {
        foreach (MainArtwork::all() as $mainArtwork) {
            $mainArtwork->delete();
        }
        foreach ($request->get("artworks") as $artwork) {

            MainArtwork::create([
                "artwork_id" => $artwork
            ]);
        }
        return redirect()->back()->with('message', "Artworks Updated");
    }
}
