@extends('admin.layout')
@section('title', 'Users')

@section('content')

    <!-- MAIN CONTENT-->
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">



                <!--       <form action="/payorder/2" method="GET">
                                              @csrf
                                              <input type="submit" name="submit" value="Pay Order">
                                          </form> -->

                @if (session()->has('message'))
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


                            <table id="users" class="table table-data2" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>name</th>
                                        <th>email</th>
                                        <th>verified</th>
                                        <th>is active</th>
                                        <th>hide</th>
                                        <th>actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr class="tr-shadow">

                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>

                                            <td>
                                                <?php
                                                if ($user->verified == 0) {
                                                    echo 'No';
                                                } elseif ($user->verified == 1) {
                                                    echo 'Yes';
                                                } elseif ($user->verified == 2) {
                                                    echo 'Declined';
                                                }
                                                ?>

                                            </td>
                                            <td>
                                                @if ($user->is_active)
                                                    <a href="/admin/user/activate/{{ $user->id }}">Active</a>
                                                @else
                                                    <a href="/admin/user/activate/{{ $user->id }}">Inactive</a>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($user->is_hidden)
                                                    <a href="/admin/user/hide/{{ $user->id }}">Unhide</a>
                                                @else
                                                    <a href="/admin/user/hide/{{ $user->id }}">Hide</a>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="table-data-feature">

                                                    <a href="/admin/user/edit/{{ $user->id }}"><button class="item"
                                                            data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i class="zmdi zmdi-edit"></i>
                                                        </button></a>
                                                    <a href="/admin/user/remove/{{ $user->id }}"><button class="item"
                                                            data-toggle="tooltip" data-placement="top" title="Delete">
                                                            <i class="zmdi zmdi-delete"></i></a>
                                                    </button>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>name</th>
                                        <th>email</th>
                                        <th>verified</th>
                                        <th>is active</th>
                                        <th>hide</th>
                                        <th>actions</th>
                                    </tr>
                                </tfoot>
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



                <script>
                    $(document).ready(function() {
                        $('#users').DataTable();
                    });
                </script>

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
