<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Role;
use Illuminate\Http\Request;
use App\User;
use Validator;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('id', 'desc')->get();
        return view('admin.users.users', compact('users'));
    }
    public function edit($user_id)
    {
        $user = User::find($user_id);
        $roles = Role::all();
        return view('admin.users.edit_user', compact('user', 'roles'));
    }

    public function update(Request $req, $user_id)
    {
        $user = User::find($user_id);
        $roles = $req->input('role') ? $req->input('role') : [];

        $user->syncRoles($roles);

        $role = Role::find($roles);
        if ($role->name == "Curator" || $role->name == "Super Admin") {
            $user->is_admin = 1;
        } else {
            $user->is_admin = 0;
        }
        $user->save();

        if (is_null($user)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {

            $user->update($req->except(['legal_image']));

            if ($req->hasFile('legal_image')) {
                $req->legal_image->store('gallery', 'public');
                $legal_image = $req->legal_image->hashName();
                $user->legal_image = $legal_image;
                $user->save();
            }
            return redirect('/admin/users')->with('message', 'User successfully updated!');
        }
    }

    public function remove($user_id)
    {
        User::find($user_id)->delete();
        return redirect('/admin/users')->with('message', 'User successfully removed!');
    }

    public function changePassword(Request $req, $user_id)
    {
        $validator = Validator::make($req->all(), [
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return redirect('/admin/users')->with('message', $validator->errors());
        }

        $user = User::find($user_id);

        if (is_null($user)) {
            return response()->json(["message" => "Record Not Found!"], 404);
        } else {
            $user->password = Hash::make($req->password);
            $user->save();
            return redirect('/admin/users')->with('message', 'User password successfully updated!');
        }
    }
}
