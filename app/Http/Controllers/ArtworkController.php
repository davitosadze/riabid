<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Artist;
use App\Artwork;
use App\MainArtwork;
use Validator;
use JWTAuth;
use Stevebauman\Location\Facades\Location;
use App\User;
use SoapClient;
use ImageOptimizer;
use Croppa;
use Mail;
use Str;

class ArtworkController extends Controller
{



    public function prideArtworks(Request $req)
    {

        if ($req->has("sort")) {
            if ($req->sort == "new") {
                $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                    ->where("artworks.pride", 1)
                    ->orderBy("artworks.id", "desc")
                    ->get();
            }
        } else {
            $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                ->where("artworks.pride", 1)
                ->inRandomOrder()
                ->get();
        }


        return response()->json($artworks, 200);
    }


    public function artworks(Request $req)
    {

        if ($req->has("sort")) {
            if ($req->sort == "new") {
                $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                    ->orderBy("artworks.id", "desc")
                    ->get();
            }
        } else {

            if ($req->has("pride")) {
                if ($req->pride == 1) {
                    $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                        ->orderBy("artworks.id", "desc")
                        ->where("artworks.pride", 1)
                        ->get();
                } elseif ($req->pride) {
                    $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                        ->orderBy("artworks.id", "desc")
                        ->where("artworks.pride", 2)
                        ->get();
                }
            } elseif ($req->recomended) {
                if ($req->recomended == "null") {
                    $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                        ->orderBy("artworks.id", "desc")
                        ->where("artists.privileged", 1)
                        ->get();
                } else {
                    $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                        ->orderBy("artworks.id", "desc")
                        ->where("artists.privileged", 1)
                        ->where("category_id", $req->recomended)
                        ->get();
                }
            } else {

                $artworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
                    ->inRandomOrder()
                    ->get();
            }
        }




        return response()->json($artworks, 200);
    }

    public function artworksPaginated(Request $req)
    {


        $limit = $req->get('limit') ? $req->get('limit') : 6;

        $artworks = Artwork::join('artists', 'artists.id', '=', 'artworks.artist_id')
            ->select(['artworks.*', 'artists.display_name']);

        if (!$req->has('year_to')) {
            $artworks->whereIn('artworks.id', MainArtwork::pluck('artwork_id'));
        }
        if ($req->get('categories')) {
            $artworks->where('category_id', $req->get('categories'));
        }
        if ($req->get('keyword')) {
            $keyword = $req->get('keyword');
            $artworks->where(function ($query) use ($keyword) {
                $query->where("title", "like", "%" . $keyword . "%")
                    ->orWhere("description", "like", "%" . $keyword . "%")
                    ->orWhere("display_name", "like", "%" . $keyword . "%");
            });
        }
        if ($req->get('price_from')) {
            $artworks->where('buy_it_now', '>', $req->get('price_from'));
        }
        if ($req->get('price_to')) {
            $artworks->where('buy_it_now', '<', $req->get('price_to'));
        }
        if ($req->get('year_from')) {
            $artworks->where('year', '>', $req->get('year_from'));
        }
        if ($req->get('year_to')) {
            $artworks->where('year', '<', $req->get('year_to'));
        }

        // $artworks = $artworks->where(function ($query) {
        //     $query->whereNull('artworks.sold_for')
        //         ->orWhere('artworks.sold_for', 0);
        // })->where('artworks.is_sold', 0)
        //     ->whereNotIn('artworks.id', function ($query) {
        //         $query->select('artwork_id')->from('auction_artworks');
        //     })
        //     ->paginate($limit);
        $artworks = $artworks->where('sold_for', 0)->paginate($limit);



        return response()->json($artworks, 200);
    }



    public function userArtworks()
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $soldArtworks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.user_id", $user_id)
            ->where("artworks.is_sold", 1)
            ->orderBy('artworks.id', 'desc')
            ->get();

        $unsoldArwtorks = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.user_id", $user_id)
            ->where("artworks.is_sold", 0)
            ->orderBy('artworks.id', 'desc')
            ->get();


        $array["sold"] = $soldArtworks;
        $array["unsold"] = $unsoldArwtorks;

        return response()->json($array, 200);
    }

    public function artwork($artwork_id)
    {
        $artwork = Artwork::join('artists', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.id", $artwork_id)
            ->select(['artworks.*', 'artists.display_name'])
            ->first();

        if (!$artwork->curator_id) {
            $curator = User::find($artwork->user_id);
            if ($curator->hasRole('Curator')) {
                $artwork->curator_id = $curator->id;
            }
        }
        if ($artwork->curator_id) {
            $artwork["curator_name"] = User::find($artwork->curator_id)->curatorBiography->curator_name;
        } else {
            $artwork["curator_name"] = "";
        }


        $other_work = Artwork::where('artist_id', $artwork->artist_id)
            ->where('id', '!=', $artwork->id)
            ->get();


        if ($artwork->is_sold) {
            $user = User::find($artwork->user_id);
            $address = $user->default_address;
        }

        if (!$artwork) {
            return response()->json("Artwork not found", 403);
        }

        $comments = User::join("comments", "comments.user_id", "users.id")
            ->where("comments.artwork_id", $artwork_id)
            ->orderBy("comments.id", "desc")
            ->get();

        return response()->json(["artwork" => $artwork, "comments" => $comments, "other_work" => $other_work], 200);
    }


    public function artworkWithArtists($artwork_id)
    {


        $artwork = Artist::join('artworks', 'artists.id', '=', 'artworks.artist_id')
            ->where("artworks.id", $artwork_id)
            ->first();


        $selected_just_for_you = Artwork::all();

        $artists = Artist::all();



        if ($artwork->is_sold) {
            $user = User::find($artwork->owner);
            $address = $user->default_address;
        }


        if (!$artwork) {
            return response()->json("Artwork not found", 403);
        }

        return response()->json(["artwork" => $artwork, "artists" => $artists, "just_for_you" => $selected_just_for_you], 200);
    }

    public function update_artwork(Request $request, $artwork_id)
    {

        ini_set('memory_limit', '256M');

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'artist_id' => 'required',
            'product_type' => 'required',
            'buy_it_now' => 'required',
            "category_id" => 'required',
            "height" => 'required',
            "width" => 'required',
            "units" => 'required',
            "medium" => 'required',

        ]);


        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $data = $request->except(['image3', 'image2', 'image1', 'image4']);
        $data["artist_price"] =  ($request->buy_it_now / 130) * 100;
        $main_link = "";

        $image_array = array();

        if ($request->hasFile("image1")) {
            $request->image1->store('artworks', 'public');
            $image = $request->image1->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            $main_link = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }

        if ($request->hasFile("image2")) {
            $request->image2->store('artworks', 'public');
            $image = $request->image2->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }


        if ($request->hasFile("image3")) {
            $request->image3->store('artworks', 'public');
            $image = $request->image3->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }



        if ($request->hasFile("image4")) {
            $request->image4->store('artworks', 'public');
            $image = $request->image4->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];
        $thumbnail_link = Artwork::where('id', $artwork_id)->first()->thumbnail_link;

        if ($request->hasFile("thumbnail")) {
            $request->thumbnail->store('artworks', 'public');
            $image = $request->thumbnail->hashName();
            $thumbnail_link = URL('/') . "/storage/artworks/" . $image;
        } else {
            if ($request->hasFile('image1')) {


                $img_name = substr($main_link, strrpos($main_link, '/') + 1);
                $rand_string = \Str::random(5);
                $thumbnail_name = "thumbnail" . $rand_string . "_" . $img_name;
                $thumbnail_link = URL('/') . "/storage/artworks/" . $thumbnail_name;

                $height = \Image::make($main_link)->height();
                $width = \Image::make($main_link)->width();

                try {
                    \Image::make($main_link)
                        ->resize(700, null, function ($constraint) {
                            $constraint->aspectRatio();
                        })
                        ->save(public_path() . "/storage/artworks/" . $thumbnail_name);
                } catch (\Exception $e) {
                    dd($e->getMessage());
                }
            }
        }



        Artwork::where('id', $artwork_id)->update(array_merge($data, ['image' => $main_link, "front_thumbnail" => $thumbnail_link, "images" => json_encode($image_array), 'user_id' => $user_id]));

        return response()->json(["success" => "Artwork successfully updated"], 200);
    }
    public function add_artwork(Request $request)
    {

        ini_set('memory_limit', '256M');

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'artist_id' => 'required',
            'product_type' => 'required',
            'buy_it_now' => 'required',
            "category_id" => 'required',
            "height" => 'required',
            "width" => 'required',
            "units" => 'required',
            "medium" => 'required',
            "request_price" => 'required'


        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $request["buy_it_now"] = $request->buy_it_now;


        $request["artist_price"] =  ($request->buy_it_now / 130) * 100;

        if ($request->get('nft_link')) {
            $request["nft_link"] = $request->get('nft_link');
        }
        $data = $request->all();

        $images = $request->images; // collection
        $main_link = "";

        $image_array = array();

        if ($request->hasFile("image1")) {
            $request->image1->store('artworks', 'public');
            $image = $request->image1->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            $main_link = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }

        if ($request->hasFile("image2")) {
            $request->image2->store('artworks', 'public');
            $image = $request->image2->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }


        if ($request->hasFile("image3")) {
            $request->image3->store('artworks', 'public');
            $image = $request->image3->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }



        if ($request->hasFile("image4")) {
            $request->image4->store('artworks', 'public');
            $image = $request->image4->hashName();
            $url = URL('/') . "/storage/artworks/" . $image;
            $model["url"] = $url;
            array_push($image_array, $model);
        } else {
            $url = 0;
        }


        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        if ($request->hasFile("thumbnail")) {
            $request->thumbnail->store('artworks', 'public');
            $image = $request->thumbnail->hashName();
            $thumbnail_link = URL('/') . "/storage/artworks/" . $image;
        } else {


            $img_name = substr($main_link, strrpos($main_link, '/') + 1);
            $rand_string = \Str::random(5);
            $thumbnail_name = "thumbnail" . $rand_string . "_" . $img_name;
            $thumbnail_link = URL('/') . "/storage/artworks/" . $thumbnail_name;

            $height = \Image::make($main_link)->height();
            $width = \Image::make($main_link)->width();

            try {
                \Image::make($main_link)
                    ->resize(700, null, function ($constraint) {
                        $constraint->aspectRatio();
                    })
                    ->save(public_path() . "/storage/artworks/" . $thumbnail_name);
            } catch (\Exception $e) {
                dd($e->getMessage());
            }
        }





        Artwork::create(array_merge($data, ['image' => $main_link, "front_thumbnail" => $thumbnail_link, "images" => json_encode($image_array), 'user_id' => $user_id]));



        return response()->json(["success" => "Artwork successfully created"], 200);
    }


    public function priceFilter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from' => 'required',
            'to' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $min_price = $request->from;
        $max_price = $request->to;
        $artworks = Artwork::whereBetween('buy_it_now', [$min_price, $max_price])->orderBy("id", "desc")->get();

        return response()->json($artworks, 200);
    }

    public function typeFilter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_type' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $product_type = $request->product_type;
        $artworks = Artwork::where("product_type", $product_type)->orderBy("id", "desc")->get();

        return response()->json($artworks, 200);
    }


    public function formatFilter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'format_type' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $format_type = $request->format_type;
        $artworks = Artwork::where("buying_format", $format_type)->orderBy("id", "desc")->get();

        return response()->json($artworks, 200);
    }

    public function dateFilter(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $date = $request->date;
        $artworks = Artwork::where("year", $date)->orderBy("id", "desc")->get();

        return response()->json($artworks, 200);
    }


    public function search($keyword)
    {
        $artworks = Artwork::where("title", "like", "%" . $keyword . "%")->orderBy("id", "desc")->get();
        return response()->json($artworks, 200);
    }


    public function delete_artwork($artwork_id)
    {
        Artwork::find($artwork_id)->delete();

        return response()->json(["success" => "Artwork successfully deleted"], 200);
    }


    public function getLowestYear()
    {
        $artwork = Artwork::where('year', '!=', NULL)
            ->where('year', '>=', 1000)
            ->orderBy('year', 'asc')->first();
        return response()->json(['year' => $artwork->year], 200);
    }

    public function requestPrice($artwork_id)
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $artwork = Artwork::find($artwork_id);
        $user = User::find($user_id);
        $owner = User::find($artwork->user_id);

        if ($owner->account_type == 3) {
            $owner_name = $owner->gallery_title;
        } else {
            $owner_name = $owner->name . " " . $owner->lastname;
        }

        $artwork_name = $artwork->title;
        $userName = $user->name . " " . $user->lastname;
        $userEmail = $user->email;
        $subject = $userName . "requested price on arwtork " . $artwork_name;
        $ownerEmail = $owner->email;
        $riaEmail = "help@riabid.ge";
        $emails = [$riaEmail, $ownerEmail];

        if ($owner->account_type == 3) {
            Mail::send(
                'email.request-price',
                ['owner_name' => $owner_name, 'artwork_name' => $artwork_name, 'userName' => $userName, 'userEmail' => $userEmail],
                function ($mail) use ($emails, $owner_name, $subject) {
                    $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                    $mail->to($emails, $owner_name);
                    $mail->subject($subject);
                }
            );
        }


        return response()->json(["success" => "Email sent successfully"], 200);
    }
}
