@extends('../admin.layout')
@section('title', 'Verification Details')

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
                                        <strong>View</strong> User verification details<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>


                                    </div>


                                    <div class="card-body card-block">
                  

                                        
                                        <a href="/admin/verification/confirm/{{$verification->id}}"><button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-dot-circle-o"></i> Confirm
                                        </button></a>
<br>
<br>
                                        <div style="width:50%;" class="card">
                                        <form action="/admin/verification/decline/{{$verification->id}}">
                                            <textarea style="width: 100%;" name="comment" id="" ></textarea>
                                            <br>
                                         <input style="width: 100%;" type="submit" value="Decline" class="btn btn-danger btn-sm">
                                           
                                        </div>

                                    </form>

                                        <br>
                                        <br>

                                        <div class="row form-group">

                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Order Status:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>
                                                
                                                <?php 
                                                if($verification->status == 1) { echo "Under Review"; } 
                                                elseif($verification->status == 2) { echo "Confirmed"; }  
                                                elseif($verification->status == 3) { echo "Declined"; } 
                                                ?>
                                                
                                            </span>                                            
                                            </div>

                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">User Email:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->email}}</span>                                            
                                            </div>



                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Id type:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->id_type}}</span>                                            
                                            </div>


                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Id number:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->id_number}}</span>                                            
                                            </div>

                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Issusing start:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->issusing_start}}</span>                                            
                                            </div>


                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Expiration date:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->expiration_date}}</span>                                            
                                            </div>



                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Front side:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->front_side}}</span>                                            
                                            </div>



                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Back side:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->back_side}}</span>                                            
                                            </div>

                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Address proof:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->address_image}}</span>                                            
                                            </div>

                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Selfie:</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                            <span>{{$verification->selfie}}</span>                                            
                                            </div>


                                        </div>
                                    </div>
                                    {{-- <div class="card-footer">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-dot-circle-o"></i> Submit
                                        </button>
                                        <button type="reset" class="btn btn-danger btn-sm">
                                            <i class="fa fa-ban"></i> Reset
                                        </button>
                                    </div> --}}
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