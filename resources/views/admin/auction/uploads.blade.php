@extends('admin.layout')
@section('title', 'Users')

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
                                <h3 class="title-5 m-b-35">Users</h3>
                                <div class="table-data__tool">
 
                                    <div class="table-data__tool-right">
                                        <a href="/admin/user/add"><button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                            <i class="zmdi zmdi-plus"></i>add item</button></a>
                                    </div> 
                                </div>
                                <div class="table-responsive table-responsive-data2">
                                    <table class="table table-data2">
                                        <thead>
                                            
                                            <tr>
                                   
                                                <th>name</th>
                                                <th>email</th>
                                                <th>mobile</th>
                                                <th>verified</th>
                                                <th>actions</th>
 
                                            </tr>
                                            
                                        </thead>
                                        <tbody>
                                            @foreach ($users as $user)
                                            <tr class="tr-shadow">
            
                                                <td>{{$user->name}}</td>
                                                <td>{{$user->email}}</td>
                                                <td >{{$user->phone_number}}</td>
                                                <td>
                                                <?php 
                                                    if($user->verified == 0) { echo "No"; }
                                                    elseif ($user->verified == 1) { echo "Yes"; }
                                                    elseif ($user->verified == 2) { echo "Declined"; }
                                                    ?>    
                                                
                                                </td>

                                                <td>
                                                    <div class="table-data-feature">
                           
                            
                                                        <a href="/admin/upload/{{$user->id}}"><button class="item" data-toggle="tooltip" data-placement="top" title="View">
                                                            <i class="zmdi zmdi-eye"></i></a>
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