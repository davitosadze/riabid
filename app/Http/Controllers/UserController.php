<?php

namespace App\Http\Controllers;

use App\User;
use App\Artist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Str;
use DB;
use App\UserVerification;
use Illuminate\Support\Facades\Mail;
use App\PasswordRecovery;
use Stevebauman\Location\Facades\Location;



class UserController extends Controller
{



    public function authenticate(Request $request)
    {
        $credentials = $request->only('email', 'password');

        $user = User::where('email', $request->email)
            ->first();
        $userCount = User::where('email', $request->email)->count();


        if ($userCount != 0) {
            $claims = ['user_id' => $user->id, 'account_type' => $user->account_type];

            if (!$user->is_active) {
                return response()->json(['error' => 'Your account need to be approved'], 400);
            }

            if ($user->is_verified == 1) {

                try {
                    if (!$token = JWTAuth::claims($claims)->attempt($credentials)) {
                        return response()->json(['error' => 'Password is incorrect'], 400);
                    }
                } catch (JWTException $e) {
                    return response()->json(['error' => 'could_not_create_token'], 500);
                }

                return response()->json($token);
            } else {
                return response()->json(['error' => 'Check your email address and verify user'], 403);
            }
        } else {
            return response()->json(["error" => "User not found"], 403);
        }
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'account_type' => 'required',
            'user_type' => 'required',

            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $location = 0;

        try {
            $legal_image_url = 0;
            if ($request->user_type == 2) {
                if ($request->hasfile("legal_image")) {
                    $request->legal_image->store('gallery', 'public');
                    $legal_number = rand(1000, 9999);

                    $legal_image = $request->legal_image->hashName();
                    $legal_image_url = URL('/') . "/storage/gallery/" . $legal_image;

                    $gallery_title = $request->gallery_title;
                    $gallery_description = $request->gallery_description;
                }
                if ($request->has("location")) {
                    $location = $request->location;
                }
            } else {
                $legal_number = 0;
                $legal_image_url = 0;
                $gallery_title = 0;
                $location = 0;
                $gallery_description = 0;
            }



            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'account_type' => $request->account_type,
                'user_type' => $request->user_type,
                'legal_image' => $legal_image_url,
                'legal_number' => $legal_number,
                'gallery_title' => $gallery_title,
                'gallery_description' => $gallery_description,
                'location' => $location,
                'password' => Hash::make($request->password),
                'package_id' => 1,
            ]);


            if ($request->account_type == 2) {
                $artist = new Artist();
                $display_name =  $request->name;
                $artist->user_id = $user->id;
                $artist->display_name = $display_name;
                $artist->approved = 0;
                $artist->save();
            }

            if ($request->account_type == 3) {
                $user->is_active = 0;
            }
            $user->save();


            $verification_code = Str::random(30);
            DB::table('user_verifications')->insert(['user_id' => $user->id, 'token' => $verification_code]);

            $name = $user->name;
            $email = $user->email;

            $subject = "Please Confirm Your Email Address For RiaBid.";
            Mail::send(
                'email.verify',
                ['name' => $name, 'verification_code' => $verification_code],
                function ($mail) use ($email, $name, $subject) {
                    $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBid");
                    $mail->to($email, $name);
                    $mail->subject($subject);
                }
            );
        } catch (JWTException $e) {
            return response()->json(['error' => 'error on emailing'], 500);
        }

        return response()->json(["success" => "Email sent"], 200);
    }


    public function updateUser(Request $request)
    {

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'email' => 'string|email|max:255|unique:users',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::find($user_id);

        if (is_null($user)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {
            $user->update($request->all());
            return response()->json(['success' => true, 'message' => 'user details updated', 'details' => $user], 200);
        }
    }

    public function myDetails()
    {
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $user = User::find($user_id);

        return response()->json($user, 200);
    }

    public function updateAngarishi(Request $request)
    {
        // $validator = Validator::make($request->all(), [
        //     'angarishis_nomeri' => 'required'
        // ]);

        // if($validator->fails()){
        //     return response()->json($validator->errors(), 400);
        // }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $user = User::find($user_id);

        $user->angarishis_nomeri = $request->angarishis_nomeri;
        $user->save();

        return response()->json(["success" => "Successfully updated"], 200);
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required|string|min:6',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }
        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $id = $decoded["user_id"];

        $user = User::find($id);

        if (is_null($user)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {
            if (Hash::check($request->old_password, $user->password)) {
                $user->password = Hash::make($request->password);
                $user->save();
                return response()->json(['success' => true, 'message' => 'user password updated', 'details' => $user, 'url' => '/api/user/changepassword/' . $id . '', 'success' => 'true'], 200);
            } else {
                return response()->json(["error" => "Password is incorrect"], 403);
            }
        }
    }

    public function verifyUser($verification_code)
    {
        $check = UserVerification::where('token', $verification_code)->first();

        if (!is_null($check)) {
            $user = User::find($check->user_id);

            if ($user->is_verified == 1) {
                return response()->json([
                    'success' => true,
                    'message' => 'Account already verified..'
                ]);
            }

            $user->update(['is_verified' => 1]);
            UserVerification::where('token', $verification_code)->delete();

            return redirect("https://riabid.com/");
        }

        return response()->json(['success' => false, 'error' => "Verification code is invalid."]);
    }

    public function hideGallery($gallery_id)
    {
        $user = User::find($gallery_id);
        if ($user->is_hidden) {
            $user->is_hidden = 0;
        } else {
            $user->is_hidden = 1;
        }
        $user->save();

        return redirect()->back();
    }

    public function activate($user_id)
    {
        $user = User::find($user_id);
        if ($user->is_active) {
            $user->is_active = 0;
        } else {
            $user->is_active = 1;
        }
        $user->save();

        return redirect()->back();
    }

    public function makeMeGallery(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'gallery_title' => 'required',
            'gallery_description' => 'required',
            'legal_image' => 'required',
            'location' => 'required',
            'legal_number' => 'required'

        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $token = JWTAuth::getToken();
        $decoded = JWTAuth::getPayload($token)->toArray();
        $user_id = $decoded["user_id"];

        $user = User::find($user_id);
        $user->user_type = 2;


        if ($request->hasfile("legal_image")) {
            $request->legal_image->store('gallery', 'public');
            $legal_image = $request->legal_image->hashName();
            $url = URL('/') . "/storage/gallery/" . $legal_image;
            $user->legal_image = $url;
        }

        $gallery_title = $request->gallery_title;
        $gallery_description = $request->gallery_description;

        $user->location = $request->location;
        $user->legal_number = $request->legal_number;
        $user->gallery_title = $gallery_title;
        $user->gallery_description = $gallery_description;
        $user->save();

        return response()->json(["success" => "Gallery successfully registered"], 200);
    }


    public function deleteUser($id)
    {
        $user_id = $id;
        $user = User::find($user_id);

        if (is_null($user)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'user deleted', 'url' => '/api/user/delete/' . $user_id . '', 'success' => 'true'], 200);
        }
    }



    public function passwordChangeRequest(Request $req)
    {

        $validator = Validator::make($req->all(), [
            'email' => 'required',

        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $user = User::where('email', $req->email)->first();

        $email = $req->email;
        $name = "RiaBid";
        $subject = "Password Reset Request";


        if ($user !== null) {



            $customClaims = ['user_id' => $user->id];

            if (!$token = JWTAuth::customClaims(['user_id' => $user->id])->fromUser($user)) {
                return response()->json(['error' => 'invalid_credentials'], 400);
            }
            $req_token =  Str::random(40);


            $recovery = new PasswordRecovery();
            $recovery->token = $req_token;
            $recovery->user_id = $user->id;
            $recovery->email = $req->email;
            $recovery->save();


            Mail::send(
                'email.changereq',
                ['token' => $req_token, 'email' => $email],
                function ($mail) use ($email, $name, $subject) {
                    $mail->from(getenv('MAIL_FROM_ADDRESS'), "RiaBID");
                    $mail->to($email, $name);
                    $mail->subject($subject);
                }
            );
        } else {
            return response()->json(["error" => "User doesn't exists"], 403);
        }
        return response()->json(["message" => "Password reset request successfully sent"], 200);
    }

    public function changePassRedirect(Request $req, $token)
    {
        $check = PasswordRecovery::where('token', $token)->first();

        if (!is_null($check)) {

            return '<script> window.location.href = "http://riabid.com/forgot?token=' . $check->token . '"; </script>';
        }

        return response()->json(['success' => false, 'error' => "Verification code is invalid."]);
    }

    public function changePass(Request $req)
    {
        $validator = Validator::make($req->all(), [
            'token' => 'required',
            'new_password' => 'required'


        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 400);
        }

        $check = PasswordRecovery::where('token', $req->token)->first();

        $user = User::find($check->user_id);

        $user->password = Hash::make($req->new_password);
        $user->save();

        $check->delete();



        $claims = ['user_id' => $user->id, 'is_admin' => $user->is_admin];

        if (!$user->is_blocked) {
            if ($user->is_verified == 1) {


                try {
                    if (!$token = JWTAuth::claims($claims)->attempt(["email" => $user->email, "password" => $req->new_password])) {
                        return response()->json(['error' => 'invalid_credentials'], 400);
                    }
                } catch (JWTException $e) {
                    return response()->json(['error' => 'could_not_create_token'], 500);
                }

                return response()->json($token);
            } else {
                return response()->json(['error' => 'Check your email address and verify user'], 403);
            }
        } else {
            return response()->json(["error" => "User is blocked"], 403);
        }


        // return response()->json(["success" => "Password successfully changed"], 403);


    }


    public function getAuthenticatedUser()
    {
        try {

            if (!$user = JWTAuth::parseToken()->authenticate()) {
                return response()->json(['user_not_found'], 404);
            }
        } catch (Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {

            return response()->json(['token_expired'], $e->getStatusCode());
        } catch (Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {

            return response()->json(['token_invalid'], $e->getStatusCode());
        } catch (Tymon\JWTAuth\Exceptions\JWTException $e) {

            return response()->json(['token_absent'], $e->getStatusCode());
        }

        return response()->json(compact('user'));
    }
}
