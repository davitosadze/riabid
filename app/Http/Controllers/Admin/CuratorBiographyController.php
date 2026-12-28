<?php

namespace App\Http\Controllers\Admin;

use App\CuratorBiography;
use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;

class CuratorBiographyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $biographies = CuratorBiography::all();
        return view('admin.curator_biographies.biographies', compact("biographies"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $curators = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Curator');
            }
        )
            ->get();


        return view('admin.curator_biographies.add_biography', compact('curators'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $biography = CuratorBiography::create([
            "curator_id" => $request->get('curator_id'),
            "curator_name" => $request->get('curator_name'),
            "curator_biography" => $request->get('curator_biography'),
            "instagram_link" => $request->get('instagram_link'),
            "facebook_link" => $request->get('facebook_link'),
            "twitter_link" => $request->get('twitter_link'),
            "website" => $request->get('website'),
        ]);

        if ($request->hasFile("image")) {
            $request->image->store('curator-files', 'public');
            $image = $request->image->hashName();
            $url = URL('/') . "/storage/curator-files/" . $image;
            $biography->image = $url;
        }

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('curator-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/curator-files/" . $file;
            $biography->file = $url;
        }

        $biography->save();

        return redirect('/admin/curator-biographies')->with('message', 'Biography Added!');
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
    public function edit(CuratorBiography $biography)
    {
        $curators = User::whereHas(
            'roles',
            function ($q) {
                $q->where('name', 'Curator');
            }
        )
            ->get();
        return view('admin.curator_biographies.edit_biography', compact('biography', 'curators'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CuratorBiography $biography)
    {
        $biography->fill([
            "curator_id" => $request->get('curator_id'),
            "curator_name" => $request->get('curator_name'),
            "curator_biography" => $request->get('curator_biography'),
            "instagram_link" => $request->get('instagram_link'),
            "facebook_link" => $request->get('facebook_link'),
            "twitter_link" => $request->get('twitter_link'),
            "website" => $request->get('website'),
        ])->save();

        if ($request->hasFile("image")) {
            $request->image->store('curator-files', 'public');
            $image = $request->image->hashName();
            $url = URL('/') . "/storage/curator-files/" . $image;
            $biography->image = $url;
        }

        if ($request->hasFile("additional_file")) {
            $request->additional_file->store('curator-files', 'public');
            $file = $request->additional_file->hashName();
            $url = URL('/') . "/storage/curator-files/" . $file;
            $biography->file = $url;
        }
        $biography->save();

        return redirect('/admin/curator-biographies')->with('message', 'Biography Updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
