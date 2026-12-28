<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Permission;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;


class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view("admin.roles.index", compact('roles'));
    }

    public function edit($id)
    {
        $role = Role::where('id', $id)
            ->with('permissions')
            ->first();

        $permissions = Permission::all();
        return view("admin.roles.edit", compact('role', 'permissions'));
    }

    public function update(Request $req, Role $role)
    {
        $role->syncPermissions($req->get('permissions'));
        return redirect()->back();
    }
}
