<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


    public function login(Request $req)
    {

        if ($req->session()->has('admin_user')) {
            return redirect('/admin/users');
        } else {
            return view('admin.login');
        }
    }

    public function auth(Request $req)
    {
        $user = User::where('email', $req->email)->first();
        if (Hash::check($req->password, $user->password)) {
            if ($user->is_admin) {
                $req->session()->put('auth_id', $user->id);
                $req->session()->put('admin_user', $req->email);
                $req->session()->put('role', $user->roles()->first());

                return redirect('/admin/users');
            } else {
                return redirect('/admin');
            }
        } else {
            return redirect('/admin');
        }
    }

    public function logout(Request $req)
    {
        $req->session()->forget('admin_user');

        return redirect('/admin');
    }
}
