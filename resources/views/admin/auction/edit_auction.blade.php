@extends('../admin.layout')
@section('title', 'Order Details')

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
                                        <strong>Make</strong> Artwork auction<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>


                                    </div>


                                    <div class="card-body card-block">
                                        <form action="/admin/artwork/auction/update/{{$artwork->id}}" method="post" enctype="multipart/form-data" class="form-horizontal">
                                            {{ csrf_field() }}

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Artwork Title</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                {{$artwork->title}}                                       
                                            </div>
                                        </div>


                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Current start date</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                               <b> {{$artwork->start_time}} </b>                                     
                                            </div>
                                        </div>


                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Current end date</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                               <b> {{$artwork->end_time}} </b>                                       
                                            </div>
                                        </div>


                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Start date</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input required type="datetime-local" id="meeting-time"
                                                required
                                                name="start_date" >                                            
                                            </div>
                                        </div>

                                        
                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">End date</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input required type="datetime-local" id="meeting-time"
                                                required
                                                name="end_date" >                                            
                                            </div>
                                        </div>

                                 

                                        <br>
                                        <br>


                                        <input style="padding:5px; background-color:green; color:white; border-radius:5px;" type="submit" name="submit" value="Update auction" >
                                        <a style="padding:5px; background-color:red; color:white; border-radius:5px;" href="/admin/artworks">Back</a>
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