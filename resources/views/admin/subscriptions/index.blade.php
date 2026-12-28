@extends('admin.layout')
@section('title', 'Subscriptions')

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
                                <h3 class="title-5 m-b-35">Subscriptions</h3>
                                <div class="table-data__tool">

                                </div>
                                <div class="table-responsive table-responsive-data2">
                                    <table class="table table-data2">
                                        <thead>
                                            
                                            <tr>
                                                
                                                <th>Email</th>

                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            @foreach ($subscriptions as $s)
                                            <tr class="tr-shadow">
            
                                                
                                                <td>{{$s->email}}</td>
   
                                                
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
                                    <p>Copyright © 2020 Riabid. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endsection