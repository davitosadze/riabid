<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use JWTAuth;
use App\Artist;
use App\Artwork;
use App\User;
use App\BidHistory;
use App\Setting;
use Stevebauman\Location\Facades\Location;




class DashboardController extends Controller
{

 

    public function resize()
    {


        $artworks = Artwork::where("thumbnail", null)
            ->get();

        foreach ($artworks as $artwork) {

            ini_set('memory_limit', '256M');

            $img = \Image::make($artwork->image);
            $img_name = substr($artwork->image, strrpos($artwork->image, '/') + 1);


            $img->resize(400, null, function ($constraint) {
                $constraint->aspectRatio();
            });

            $thumbnail_name = "thumbnail_" . $img_name;
            $thumbnail_link = URL('/') . "/storage/artworks/" . $thumbnail_name;

            $img->save("storage/artworks/" . $thumbnail_name . "");
            $artwork->thumbnail = $thumbnail_link;
            $artwork->save();
        }
    }



    public function index()
    {

        $token = JWTAuth::getToken();

        if ($token) {

            $decoded = JWTAuth::getPayload($token)->toArray();
            $user_id = $decoded["user_id"];
            $user = User::find($user_id);
        } else {
            $user = [];
        }


        $auctions = Artist::join("artworks", "artworks.artist_id", "artists.id")->where("artworks.on_auction", 1)->orderBy("artworks.id", "desc")->get();

        $selected_just_for_you = Artist::join("artworks", "artworks.artist_id", "artists.id")->where('artists.privileged', 1)
            ->inRandomOrder()
            ->limit(20)
            ->get();

        $trending = Artist::join("artworks", "artworks.artist_id", "artists.id")->inRandomOrder()->limit(8)->get();

        $photography = Artist::join("artworks", "artworks.artist_id", "artists.id")
            ->where("artworks.category_id", 3)
            ->inRandomOrder()
            ->limit(20)
            ->get();

        $prideArtworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.pride", 1)
            ->inRandomOrder()
            ->limit(20)
            ->get();

        $special = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.special", 1)
            ->inRandomOrder()
            ->limit(20)
            ->get();
 

        $curators = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Curator');
            }
        )
            ->with('curatorBiography')
            ->get();

        return response()->json(["auctions" => $auctions, "pride" => $prideArtworks, "photography" => $photography, "special" => $special, "selected_just_for_you" => $selected_just_for_you, "trending" => $trending, "curators" => $curators, "user" => $user], 200);
    }

    public function myBids()
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $mybids = Artwork::join("bidding_history", "bidding_history.artwork_id", "artworks.id")->where("bidding_history.user_id", $user_id)->groupBy("bidding_history.artwork_id")->orderBy("bidding_history.id", "desc")->get();

 
        return response()->json($mybids, 200);
    }

    public function myBidsDetails($artwork_id)
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $mybids = Artwork::join("bidding_history", "bidding_history.artwork_id", "artworks.id")->where("bidding_history.user_id", $user_id)->where("bidding_history.artwork_id", $artwork_id)->orderBy("bidding_history.id", "desc")->get();

        return response()->json($mybids, 200);
    }

    public function curatorArtworks()
    {
        $settings = Setting::find(1);
        $curator_id = $settings->main_page_curator_id;
       $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->select(['artworks.id', 'artworks.category_id', 'artworks.height', 'artworks.width', 'artworks.depth', 'artworks.thumbnail', 'artworks.front_thumbnail', 'artworks.title', 'artworks.description', 'artworks.buy_it_now', 'artists.display_name', 'artworks.artist_id'])
            ->paginate(6);

        $curator = User::where('id', $curator_id)
            ->select(['id', 'name', 'lastname'])
            ->first();


        return response()->json(["data" => ["curator" => $curator, "artworks" => $artworks], "success" => true], 200);
    }
}
