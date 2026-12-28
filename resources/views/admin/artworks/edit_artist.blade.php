@extends('../admin.layout')
@section('title', 'Edit artist')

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
                                        <strong>Edit</strong> artist info
                                    </div>
                                    <div class="card-body card-block">
                                        <form action="/admin/artist/update/{{$artist->id}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            {{ csrf_field() }}
 
 
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Given name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->given_name}}" type="text" id="text-input" name="given_name" placeholder="Given name" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Middle name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->middle_name}}" type="text" id="text-input" name="middle_name" placeholder="Middle name" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Family name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->family_name}}" type="text" id="text-input" name="family_name" placeholder="Family name" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Display name</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->display_name}}" type="text" id="text-input" name="display_name" placeholder="Display name" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Birth year</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->birth_year}}" type="text" id="text-input" name="birth_year" placeholder="Birth" class="form-control">
                                                </div>
                                            </div>


                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Death year</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input value="{{$artist->death_year}}" type="text" id="text-input" name="death_year" placeholder="Death" class="form-control">
                                                </div>
                                            </div>
          
                                            <div class="row form-group">
                                                <div class="col col-md-3">
                                                    <label for="text-input" class=" form-control-label">Image</label>
                                                </div>
                                                <div class="col-12 col-md-9">
                                                    <input type="file" id="text-input" name="avatar"  class="form-control">
                                                </div>
                                            </div>

                                        <input type="submit" name="submit" value="Update artist" >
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

  
@endsection