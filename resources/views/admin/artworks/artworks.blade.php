@extends('admin.layout')
@section('title', 'Artwroks')

@section('content')

    <!-- MAIN CONTENT-->
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">



                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <h3 class="title-5 m-b-35">Artworks</h3>
                        <div class="table-data__tool">

                            <div class="table-data__tool-right">
                                <a href="/admin/artwork/add"><button class="au-btn au-btn-icon au-btn--green au-btn--small">
                                        <i class="zmdi zmdi-plus"></i>add item</button></a>
                            </div>
                        </div>
                        <div class="table-responsive table-responsive-data2">


                            <table data-order='[[ 0, "desc" ]]' id="artworks" class="table table-data2" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>artwork title</th>
                                        @if (Session::get('role') && Session::get('role')->name == 'Super Admin')
                                            <th>special</th>
                                            <th>for organization</th>
                                            <th>in ria gallery</th>
                                        @endif

                                        @if (Session::get('role') && Session::get('role')->name == 'Curator')
                                            <th>my choice</th>
                                        @endif
                                        <th>artist price</th>
                                        <th>our price</th>
                                        <th>profit</th>
                                        <th>year</th>
                                        <th>artist</th>
                                        <th>make auction</th>
                                        <th>actions</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($artworks as $artwork)
                                        <tr class="tr-shadow">
                                            <td>{{ $artwork->id }}</td>
                                            <td>{{ $artwork->title }}</td>


                                            @if (Session::get('role') && Session::get('role')->name == 'Super Admin')
                                                <td>
                                                    @if (!$artwork->special)
                                                        <a class="btn btn-primary"
                                                            href="/admin/artwork/special/{{ $artwork->id }}">+</a>
                                                    @else
                                                        <a class="btn btn-danger"
                                                            href="/admin/artwork/special/{{ $artwork->id }}">-</a>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if (!$artwork->for_organization)
                                                        <a class="btn btn-primary"
                                                            href="/admin/artwork/for-organization/{{ $artwork->id }}">+</a>
                                                    @else
                                                        <a class="btn btn-danger"
                                                            href="/admin/artwork/for-organization/{{ $artwork->id }}">-</a>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if (!$artwork->gallery_user_id)
                                                        <a class="btn btn-primary"
                                                            href="/admin/artwork/add-to-gallery/{{ $artwork->id }}">+</a>
                                                    @else
                                                        <a class="btn btn-danger"
                                                            href="/admin/artwork/add-to-gallery/{{ $artwork->id }}">-</a>
                                                    @endif
                                                </td>
                                            @endif
                                            @if (Session::get('role') && Session::get('role')->name == 'Curator')
                                                @if ($artwork->curator_id == Session::get('auth_id'))
                                                    <td><a class="btn btn-danger"
                                                            href="{{ route('admin.curators.removeChoice', $artwork->id) }}">-</a>
                                                    </td>
                                                @else
                                                    <td><a class="btn btn-primary"
                                                            href="{{ route('admin.curators.makeChoice', $artwork->id) }}">+</a>
                                                    </td>
                                                @endif
                                            @endif

                                            <td>{{ $artwork->artist_price }}$</td>
                                            <td>{{ $artwork->buy_it_now }}$</td>
                                            <td><b>{{ $artwork->buy_it_now - $artwork->artist_price }}$</b></td>

                                            <td>{{ $artwork->year }}</td>
                                            <td>{{ $artwork->display_name }}</td>


                                            @if ($artwork->on_auction)
                                                @if ($artwork->auction_status == 2)
                                                    <td>Auction Finished</td>
                                                @else
                                                    <td><a style="padding:5px; background-color:green; color:white; border-radius:5px;"
                                                            href="/admin/artwork/auction/edit/{{ $artwork->id }}">Edit
                                                            auction</a>
                                                        <a style="padding:5px; background-color:red; color:white; border-radius:5px;"
                                                            href="/admin/artwork/auction/disable/{{ $artwork->id }}">Disable
                                                            auction</a>
                                                    </td>
                                                @endif
                                            @else
                                                <td><a style="padding:5px; background-color:green; color:white; border-radius:5px;"
                                                        href="/admin/artwork/auction/{{ $artwork->id }}">Make auction</a>
                                                </td>
                                            @endif

                                            <td>
                                                <div class="table-data-feature">

                                                    <a href="/admin/artwork/edit/{{ $artwork->id }}"><button
                                                            class="item" data-toggle="tooltip" data-placement="top"
                                                            title="Edit">
                                                            <i class="zmdi zmdi-edit"></i>
                                                        </button></a>
                                                    <a href="/admin/artwork/delete/{{ $artwork->id }}"><button
                                                            class="item" data-toggle="tooltip" data-placement="top"
                                                            title="Delete">
                                                            <i class="zmdi zmdi-delete"></i>
                                                        </button></a>

                                                    </button>

                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach


                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>artwork title</th>
                                        <th>starred</th>
                                        <th>artist price</th>
                                        <th>our price</th>
                                        <th>profit</th>
                                        <th>year</th>
                                        <th>artist</th>
                                        <th>make auction</th>
                                        <th>actions</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <script>
                                $(document).ready(function() {
                                    $('#artworks').DataTable();
                                });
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
