<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index() {
        $posts = Post::all();
        return view("admin.posts.index", compact('posts'));
    }

    public function add() {
        return view("admin.posts.add");
    }

    public function insert(Request $req) {
        $post = new Post();
        $post->title = $req->title;
        $post->description = $req->post_description;

        if($req->hasFile("image")) {
            $req->image->store('post-images', 'public');
            $image = $req->image->hashName();
            $url = URL('/') . "/storage/post-images/" . $image;
            $post->image = $url;
        }

        $post->save();
        
        return redirect("/admin/blog")->with("message", "Post Added Successfully");
    }

    public function post(Post $post) {
        return view("admin.posts.edit", compact('post'));
    }

    public function update(Request $req, Post $post) {
        $post->title = $req->title;
        $post->description = $req->post_description;

        if($req->hasFile("image")) {
            $req->image->store('post-images', 'public');
            $image = $req->image->hashName();
            $url = URL('/') . "/storage/post-images/" . $image;
            $post->image = $url;
        }

        $post->save();

        return redirect("/admin/blog")->with("message", "Post Updated Successfully");

    }

    public function delete(Post $post) {
        $post->delete();
        return redirect()->back()->with('message', "Post Successfully Deleted");
    }
}
