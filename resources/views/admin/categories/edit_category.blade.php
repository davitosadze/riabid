@extends('../admin.layout')
@section('title', 'Edit category')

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
                                        <strong>Edit</strong> category
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="/admin/category/update/{{$category->id}}" method="post" enctype="multipart/form-data" class="form-horizontal">

                                            @csrf
 
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">ნაწარმოები</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$category->nawarmoebi}}" type="text" id="text-input" name="nawarmoebi" placeholder="ნაწარმოები" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">ავტორი</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$category->avtori}}" type="text" id="text-input" name="avtori" placeholder="ავტორი" class="form-control">
                                                </div>
                                            </div>


          
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">სურათი</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="file" id="text-input" name="surati"  class="form-control">
                                                </div>
                                            </div>

                                            <img src="{{$category->surati}}" style="width: 200px" alt="">




                                                      
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">ბექგრაუნდი</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="file" id="text-input" name="background"  class="form-control">
                                                </div>
                                            </div>
                                            <img src="{{$category->background}}" style="width: 200px" alt="">




                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">არის ბექგრაუნდი?</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input @if($category->is_background) checked @endif value="1" type="checkbox" id="text-input" name="is_background"  class="form-control">
                                                </div>
                                            </div>

 
                                        <input type="submit" name="submit" value="Update" >
                                        </form>
                                    </div>
 
                                </div>
 
                            </div>
                      
                      
                        <div class="row">
                            <div class="col-md-12">
                                <div class="copyright">
                                    <p>Copyright © 2021 Vefxistyaosani. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

  
@endsection