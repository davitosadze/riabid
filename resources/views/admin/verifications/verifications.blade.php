@extends('admin.layout')
@section('title', 'Verifications')

@section('content')

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
      
      
    
                        @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-12">
                                <!-- DATA TABLE -->
                                <h3 class="title-5 m-b-35">Verifications</h3>
                                <div class="table-data__tool">
  
                                </div>
                                <div class="table-responsive table-responsive-data2">
                                    <table class="table table-data2">
                                        <thead>
                                            
                                            <tr>
                                   
                                                <th>status</th>
           
                                                <th>user</th>
                                                <th>mobile</th>
                                                <th>actions</th>

 
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            @foreach ($verifications as $verification)
                                            <tr class="tr-shadow">
                                                <td><?php 
                                                if($verification->status == 1) { echo "Under Review"; } 
                                                elseif($verification->status == 2) { echo "Confirmed"; }  
                                                elseif($verification->status == 3) { echo "Declined"; } 
                                                ?></td>
                                                <td>{{$verification->email}}</td>
                                                <td>{{$verification->phone_number}}</td>

                                                
      
                                       
                                                <td>
                                                    <div class="table-data-feature">
                           
                                                        <a href="/admin/verification/view/{{$verification->id}}"><button class="item" data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i class="zmdi zmdi-edit"></i>
                                                        </button></a>
                                                    
                                                        </button>
 
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr class="spacer"></tr>
                                             
                                        </tbody>
                                    </table>
                                </div>
                                <!-- END DATA TABLE -->
                            </div>
                        </div>
                        <div class="row m-t-30">
                            <div class="col-md-12">
                                <!-- DATA TABLE-->
                                <div class="table-responsive m-b-40">
 
                                </div>
                                <!-- END DATA TABLE-->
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
            @endsection