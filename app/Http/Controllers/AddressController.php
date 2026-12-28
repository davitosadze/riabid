<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Addresses;
use Faker\Provider\ar_JO\Address;
use JWTAuth;
use Validator;
use App\User;

class AddressController extends Controller
{

    public function myAddresses()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $myaddresses = Addresses::where("user_id", $user_id)->orderBy("id", "desc")->get();
        $user = User::find($user_id);


        return response()->json(["addresses" => $myaddresses, "iban" => $user->angarishis_nomeri], 200);
    }

    public function add(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'address_1' => 'required',
            'zip' => 'required',
            'country' => 'required',
            'city' => 'required',
            'full_name' => 'required',
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];



        $addresses = Addresses::where("user_id", $user_id)->get();
        foreach ($addresses as $add) {
            $add->is_default = 0;
            $add->save();
        }

        $address = new Addresses();
        $address->full_name = $req->full_name;
        $address->is_default = 1;
        $address->state = $req->state;
        $address->zip = $req->zip;
        $address->address_1 = $req->address_1;
        $address->country = $req->country;
        $address->city = $req->city;
        $address->mobile = $req->mobile;
        $address->address_2 = $req->address_2;
        $address->user_id = $user_id;
        $address->iban = $req->iban;

        $address->save();

        $user = User::find($user_id);
        if ($user->default_address != 0) {
            $user->default_address = $address->id;
            $user->save();
        }

        return response()->json(["success" => "Address successfully added"], 200);
    }


    public function edit(Request $req, $address_id)
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $address = Addresses::find($address_id);
        $address->fill($req->all())->save();


        return response()->json(["success" => "Address successfully updated"], 200);
    }

    public function makeDefault($address_id)
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $user = User::find($user_id);
        $user->default_address = $address_id;
        $user->save();

        return response()->json(["success" => "Address successfully updated"], 200);
    }

    public function delete($address_id)
    {

        Addresses::find($address_id)->delete();
        return response()->json(["error" => "Address successfully deleted"], 200);
    }
}
