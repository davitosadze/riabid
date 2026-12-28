@extends('admin.layout')
@section('title', 'Requested Auctions')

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
                                <h3 class="title-5 m-b-35">Requested Auctions</h3>
                                <div class="table-data__tool">

                                </div>
                                <div class="table-responsive table-responsive-data2">


                                    <table id="auctions" class="table table-data2" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Artwork Title</th>
                                                <th>User Email</th>
                                                <th>actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($auction_requests as $ac)
                                            <tr class="tr-shadow">
            
                                                
                                                <td>{{$ac->title}}</td>
                                                <td>{{$ac->email}}</td>
                    
                                                <td>
                                                    <div class="table-data-feature">
                                                        @if($ac->approved == 0)
                                                        <a href="/admin/auctions/approve/{{$ac->id}}">Approve Auction</a>
                                                        <br>
                                                        
                                                        <a href="/admin/auctions/decline/{{$ac->id}}">Decline Auction</a>

                                                        @endif
         
 
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Artwork Title</th>
                                                <th>User Email</th>
                                                <th>actions</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <script>
                                        $(document).ready(function() {
                                            $('#auctions').DataTable();
                                        } );
                                    </script>

                                 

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