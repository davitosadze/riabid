@extends('../admin.layout')
@section('title', 'Update Auction Place')

@section('content')

    <!-- MAIN CONTENT-->
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
                    integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
                    crossorigin="anonymous"></script>


                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">
                        {{ $error }}
                    </div>
                @endforeach

                <div class="row">

                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Add</strong> auction info
                            </div>
                            <div class="card-body card-block">
                                <form action="/admin/auction-places/{{ $auction_place->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    @method('PUT')
                                    {{ csrf_field() }}


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Auction Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value="{{ $auction_place->name }}"
                                                name="name" placeholder="Name" class="form-control">
                                        </div>
                                    </div>




                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Date</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="date" id="text-input" value="{{ $auction_place->date }}"
                                                name="date" placeholder="Date" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Address</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value="{{ $auction_place->address }}"
                                                name="address" placeholder="Address" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">City</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value="{{ $auction_place->city }}"
                                                name="city" placeholder="City" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Description</label>
                                        </div>
                                        <div class="col-12 col-md-9">

                                            <textarea name="description_ck" placeholder="Description" class="form-control" id="" cols="30"
                                                rows="3">{{ $auction_place->description }}</textarea>
                                            <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
                                            <script>
                                                CKEDITOR.replace('description_ck');
                                            </script>
                                        </div>
                                    </div>




                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Artworks</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <select data-placeholder="Select Artworks To Show..." multiple
                                                class="chosen-select form-control" name="artworks[]">
                                                <option value=""></option>
                                                @foreach ($artworks as $artwork)
                                                    <option
                                                        @foreach ($collection_artwork_ids as $id) @if ($id == $artwork->id) selected @endif @endforeach
                                                        value="{{ $artwork->id }}">{{ $artwork->title }}</option>
                                                @endforeach

                                            </select>
                                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
                                            <script src="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.jquery.min.js"></script>
                                            <link href="https://cdn.rawgit.com/harvesthq/chosen/gh-pages/chosen.min.css"
                                                rel="stylesheet" />
                                            <script>
                                                $(".chosen-select").chosen({
                                                    no_results_text: "Oops, nothing found!"
                                                })
                                            </script>
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Artworks To Show On
                                                Front</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <select data-placeholder="Select Artworks To Show On Front..." multiple
                                                class="chosen-select form-control" name="front-artworks[]">
                                                <option value=""></option>
                                                @foreach ($artworks as $artwork)
                                                    <option
                                                        @foreach ($front_artwork_ids as $id) @if ($id == $artwork->id) selected @endif @endforeach
                                                        value="{{ $artwork->id }}">{{ $artwork->title }}</option>
                                                @endforeach

                                            </select>

                                            <script>
                                                $(".chosen-select").chosen({
                                                    no_results_text: "Oops, nothing found!"
                                                })
                                            </script>
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Auction Image</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" name="image" class="form-control">
                                        </div>
                                    </div>
                                    @foreach ($auction_place->getMedia('auction-images') as $image)
                                        <img style="margin:10px; width:200px;" src="{{ $image->original_url }}" />
                                    @endforeach


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">PDF File</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" name="additional_file" class="form-control">
                                        </div>
                                    </div>

                                    <center>
                                        @if ($auction_place->additional_file)
                                            <a href="{{ $auction_place->additional_file }}">Additional File</a>
                                            <br>
                                        @endif
                                    </center>

                                    <input type="submit" name="submit" value="Update Auction">
                                </form>
                            </div>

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
    </div>


@endsection
