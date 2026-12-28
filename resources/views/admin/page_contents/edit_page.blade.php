@extends('../admin.layout')
@section('title', 'Update Page Info')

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
                                        Edit <strong>{{$page->page_title}}</strong> info
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="/admin/pages/update/{{$page->id}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            {{ csrf_field() }}

                                            <div class="form-group">
                                                <textarea class="page-content form-control" name="page_content">{{$page->content}}</textarea>
                                            </div>
 
                                        <input type="submit" name="submit" value="Update Page Info" >
                                        </form>
                                    </div>
 
                                </div>
 
                            </div>
                      
                      
                        <div class="row">
                            <div class="col-md-12">
                                <div class="copyright">
                                    <p>Copyright © 2020 RiaBid. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.ckeditor.com/4.12.1/standard/ckeditor.js"></script>

        <script type="text/javascript">
            $(document).ready(function () {
                $('.page_content').ckeditor();
            });

            CKEDITOR.replace('page_content', {
                filebrowserUploadUrl: "{{route('ckeditor.image-upload', ['_token' => csrf_token() ])}}",
                filebrowserUploadMethod: 'form'
            });

        </script>
@endsection