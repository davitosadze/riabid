@extends('admin.layout')
@section('title', 'Press')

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
                                <h3 class="title-5 m-b-35">Collections</h3>
                                <div class="table-data__tool">
 
                                    <div class="table-data__tool-right">
                                        <a href="/admin/collections/add"><button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                            <i class="zmdi zmdi-plus"></i>add item</button></a>
                                    </div> 
                                </div>
                                <div class="table-responsive table-responsive-data2">

                                    <table id="collections" class="table table-data2" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Name</th>
                                                <th>actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($collections as $collection)
                                            <tr class="tr-shadow">
                                                <td>{{$collection->id}}</td>
                                                <td>{{$collection->collection_name}}</td>
                    
                                                <td>
                                                    <div class="table-data-feature">
                                               
                                                        <a href="/admin/collections/edit/{{$collection->id}}"><button class="item" data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i class="zmdi zmdi-edit"></i>
                                                        </button></a>
                                                        <a href="/admin/collections/delete/{{$collection->id}}"><button class="item" data-toggle="tooltip" data-placement="top" title="Delete">
                                                            <i class="zmdi zmdi-delete"></i></a>
                                                        </button>
 
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach

                                            
                                        </tbody>
                
                                    </table>
                                    <script>
                                        $(document).ready(function() {
                                            $('#collections').DataTable();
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
                                    <p>Copyright © 2020 RiaBid. All rights reserved.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endsection