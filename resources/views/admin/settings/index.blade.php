@extends('../admin.layout')
@section('title', 'Site Settings')

@section('content')

    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">



                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <div class="row form-group">
                    <div class="col col-md-3">
                        <h3 class="title-5 m-b-35"> Main Artworks </h3>
                    </div>
                    <div class="col-12 col-md-9">
                        <form method="post" action="{{ route('updateMainArtworks') }}">
                            @csrf
                            <select data-placeholder="Select Artworks To Show..." multiple
                                class="chosen-select form-control" name="artworks[]">
                                <option value=""></option>
                                @foreach ($artworks as $artwork)
                                    <option
                                        @foreach ($mainArtworks as $mainArtwork) @if ($mainArtwork->artwork_id == $artwork->id) selected @endif @endforeach
                                        value="{{ $artwork->id }}">{{ $artwork->title }}</option>
                                @endforeach

                            </select>
                            <input type="submit" name="submit" class="mt-2 btn btn-primary" value="Save" id="">
                        </form>

                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
                        <script src="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.jquery.min.js"></script>
                        <link href="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.min.css" rel="stylesheet" />
                        <script>
                            $(".chosen-select").chosen({
                                no_results_text: "Oops, nothing found!"
                            })
                        </script>
                    </div>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <h3 class="title-5 m-b-35"> Curator For Main Page </h3>
                        <form method="post" action="{{ route('updateSettings') }}">
                            @csrf
                            <select class="form-control" name="curator_id" id="">
                                <option value="0">Select Curator</option>
                                @foreach ($curators as $curator)
                                    <option @if ($curator->id == $setting->main_page_curator_id) selected @endif value="{{ $curator->id }}">
                                        {{ $curator->name }}</option>
                                @endforeach
                            </select>
                            <br>
                            <select class="form-control" name="auction_id" id="">
                                <option value="0">Select Auction</option>
                                @foreach ($auctions as $auction)
                                    <option @if ($auction->id == $setting->auction_id) selected @endif value="{{ $auction->id }}">
                                        {{ $auction->name }}</option>
                                @endforeach
                            </select>
                            <br>
                            <input type="submit" name="submit" class="btn btn-primary" value="Save" id="">
                        </form>
                    </div>
                </div>
                <hr>




                <div class="row">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <h3 class="title-5 m-b-35">Cover Images</h3>
                        <div class="table-data__tool">

                            <div class="table-data__tool-right">
                                <a href="/admin/cover-images/add"><button
                                        class="au-btn au-btn-icon au-btn--green au-btn--small">
                                        <i class="zmdi zmdi-plus"></i>Add New Cover Image</button></a>
                            </div>
                        </div>
                        <div class="table-responsive table-responsive-data2">
                            <table class="table table-data2">
                                <thead>

                                    <tr>

                                        <th>ID</th>
                                        <th>Title</th>

                                        <th>Image</th>
                                        <th>Created At</th>
                                        <th>Action</th>


                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($cover_images as $image)
                                        <tr class="tr-shadow">
                                            <td>{{ $image->id }}</td>
                                            <td>{{ $image->title }}</td>

                                            <td><img style="width:150px;" src="{{ $image->image_link }}"></td>
                                            <td>{{ $image->created_at }}</td>
                                            <td>
                                                <div class="table-data-feature">

                                                    <a href="/admin/cover-images/{{ $image->id }}"><button
                                                            class="item" data-toggle="tooltip" data-placement="top"
                                                            title="Edit">
                                                            <i class="zmdi zmdi-edit"></i>
                                                        </button></a>
                                                    <a href="/admin/cover-images/delete/{{ $image->id }}"><button
                                                            class="item" data-toggle="tooltip" data-placement="top"
                                                            title="Delete">
                                                            <i class="zmdi zmdi-delete"></i></a>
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

                <br>
                <br>

                <div class="row">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <h3 class="title-5 m-b-35">Pages</h3>
                        <div class="table-data__tool">

                            <div class="table-data__tool-right">
                            </div>
                        </div>
                        <div class="table-responsive table-responsive-data2">
                            <table class="table table-data2">
                                <thead>

                                    <tr>

                                        <th>ID</th>

                                        <th>Page Name</th>
                                        <th>Created At</th>
                                        <th>Action</th>


                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($pages as $page)
                                        <tr class="tr-shadow">
                                            <td>{{ $page->id }}</td>
                                            <td>{{ $page->page_title }}</td>
                                            <td>{{ $page->created_at }}</td>
                                            <td>
                                                <div class="table-data-feature">

                                                    <a href="/admin/pages/{{ $page->id }}"><button class="item"
                                                            data-toggle="tooltip" data-placement="top" title="Edit">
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
                            <p>Copyright © 2020 RiaBid. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
