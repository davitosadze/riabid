@extends('../admin.layout')
@section('title', 'Update Post')

@section('content')
      
            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous"></script>

                            
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger">
                            {{ $error }}
                        </div>
                    @endforeach
 
                        <div class="row">
                          
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <strong>Update</strong> post info
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="/admin/blog/update/{{$post->id}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            {{ csrf_field() }}
 
 
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Title</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="text" id="text-input" name="title" value="{{$post->title}}" placeholder="Title" class="form-control">
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Description:</label>
                                                </div>
                                                <textarea class="page-content form-control" name="post_description">{{$post->description}}</textarea>
                                            </div>


          
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Image</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="file" id="text-input" name="image"  class="form-control">
                                                </div>
                                                <img src="{{$post->image}}" style="text-align: center; width:250px;" alt="">

                                            </div>
 
                                        <input type="submit" name="submit" value="Update blog post" >
                                        </form>
                                    </div>
 
                                </div>
 
                            </div>
                      
                      
                        <div class="row">
                            <div class="col-md-12">
                                <div class="copyright">
                                    <p>Copyright © 2020 RiBid. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.ckeditor.com/4.12.1/standard/ckeditor.js"></script>

        <script type="text/javascript">

            CKEDITOR.replace('post_description', {
                filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form'
            });

        </script>
@endsection