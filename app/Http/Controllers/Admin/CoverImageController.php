<?php

namespace App\Http\Controllers\Admin;

use App\CoverImage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CoverImageController extends Controller
{

    public function add()
    {
        return view("admin.cover_images.add_cover_image");
    }

    public function insert(Request $req)
    {
        $cover_image = new CoverImage();
        $cover_image->title = $req->title;
        $cover_image->category = $req->category;
        $cover_image->author = $req->author;
        $cover_image->year = $req->year;
        $cover_image->link = $req->link;
        if ($req->hasFile("image_desktop")) {
            $req->image_desktop->store('cover-images', 'public');
            $image = $req->image_desktop->hashName();
            $url = URL('/') . "/storage/cover-images/" . $image;
            $cover_image->image_link = $url;
        }

        if ($req->hasFile("image_mobile")) {
            $req->image_mobile->store('cover-images', 'public');
            $image = $req->image_mobile->hashName();
            $url = URL('/') . "/storage/cover-images/" . $image;
            $cover_image->image_link_mobile = $url;
        }

        $cover_image->save();

        return redirect('/admin/settings')->with('message', 'Cover Image Added!');
    }

    public function edit($id)
    {
        $image = CoverImage::find($id);
        return view("admin.cover_images.edit_cover_image", compact("image"));
    }

    public function update(Request $req, $id)
    {

        $cover_image = CoverImage::find($id);
        $cover_image->title = $req->title;
        $cover_image->category = $req->category;
        $cover_image->author = $req->author;
        $cover_image->year = $req->year;
        $cover_image->link = $req->link;
        if ($req->hasFile("image_desktop")) {
            $req->image_desktop->store('cover-images', 'public');
            $image = $req->image_desktop->hashName();
            $url = URL('/') . "/storage/cover-images/" . $image;
            $cover_image->image_link = $url;
        }

        if ($req->hasFile("image_mobile")) {
            $req->image_mobile->store('cover-images', 'public');
            $image = $req->image_mobile->hashName();
            $url = URL('/') . "/storage/cover-images/" . $image;
            $cover_image->image_link_mobile = $url;
        }

        $cover_image->save();

        return redirect('/admin/settings')->with('message', 'Cover Image Added!');
    }

    public function delete($id)
    {
        CoverImage::find($id)->delete();
        return redirect('/admin/settings')->with('message', 'Cover Image Deleted!');
    }
}
