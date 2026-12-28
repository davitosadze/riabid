<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\PageContent;
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    public function edit($page_id) {
        $page = PageContent::find($page_id);
        return view("admin.page_contents.edit_page", compact("page"));
    }

    public function update(Request $req, $page_id) {
        $page = PageContent::find($page_id);
        $page->content = $req->page_content;
        $page->save();

        return redirect('/admin/settings')->with('message', 'Page successfully updated!');

    }

    public function upload(Request $request) {
        if($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName.'_'.time().'.'.$extension;
            $request->file('upload')->move(public_path('images'), $fileName);
            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('images/'.$fileName); 
            $msg = 'Image successfully uploaded'; 
            $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";
               
            @header('Content-type: text/html; charset=utf-8'); 
            echo $response;
    }
}

}
