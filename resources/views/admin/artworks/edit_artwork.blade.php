@extends('../admin.layout')
@section('title', 'Edit artwork')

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
                                <strong>Update</strong> artwork
                                <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>


                            </div>


                            <div class="card-body card-block">

                                <form method="POST" style="text-align:right;"
                                    action="{{ route('artworks.makeSold', $artwork->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <input @if ($artwork->is_sold) checked @endif type="checkbox" class=""
                                        name="is_sold" id=""> Is Sold
                                    <input type="submit" class="btn btn-primary" name="submit" value="Submit"
                                        id="">
                                </form>

                                <hr>

                                <form action="/admin/artwork/update/{{ $artwork->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}

                                    <input @if ($artwork->is_curated) checked @endif type="checkbox" class=""
                                        name="is_curated" id=""> Curated
                                    <br>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">If artwork is curated,
                                                select curated by</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <select name="curator_id" class="form-control" id="">
                                                <option value="0">Please Select</option>

                                                @foreach ($curators as $curator)
                                                    <option
                                                        @if ($artwork->curator_id) @if ($artwork->curator_id == $curator->id) selected @endif
                                                        @endif
                                                        value="{{ $curator->id }}">{{ $curator->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <br>
                                    <input @if ($artwork->is_featured) checked @endif type="checkbox" class=""
                                        name="is_featured" id=""> Featured
                                    <br>
                                    <input @if ($artwork->is_trending) checked @endif type="checkbox" class=""
                                        name="is_trending" id=""> Trending
                                    <br><br>
                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Title</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->title }}" type="text" id="text-input"
                                                name="title" placeholder="Title" class="form-control">
                                        </div>
                                    </div>



                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Year</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->year }}" type="text" id="text-input"
                                                name="year" placeholder="Year" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">NFT Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->nft_link }}" type="text" id="text-input"
                                                name="nft_link" placeholder="NFT Link" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Height</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->height }}" type="text" id="text-input"
                                                name="height" placeholder="Height" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Width</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->width }}" type="text" id="text-input"
                                                name="width" placeholder="Width" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Depth</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->depth }}" type="text" id="text-input"
                                                name="depth" placeholder="Depth" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Units</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->units }}" type="text" id="text-input"
                                                name="units" placeholder="Units" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Medium</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->medium }}" type="text" id="text-input"
                                                name="medium" placeholder="Medium" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Image</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Artist</label>
                                        </div>
                                        <div class="selector-artists col-12 col-md-9">
                                            <select class="form-control" name="artist_id" id="">
                                                @foreach ($artists as $artist)
                                                    <option value="{{ $artist->id }}">{{ $artist->display_name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <script>
                                                $(".selector-artists select").val("{{ $artwork->artist_id }}");
                                            </script>
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Collection</label>
                                        </div>
                                        <div class="selector-collections col-12 col-md-9">
                                            <select class="form-control" name="collection_id" id="">
                                                <option selected value="0">None</option>
                                                @foreach ($collections as $collection)
                                                    <option value="{{ $collection->id }}">
                                                        {{ $collection->collection_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <script>
                                        $(".selector-collections select").val("{{ $artwork->collection_id }}");
                                    </script>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Buy it now</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->buy_it_now }}" type="text" id="text-input"
                                                name="buy_it_now" placeholder="Buy it now" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Sold For</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->sold_for }}" type="text" id="text-input"
                                                name="sold_for" placeholder="Buy it now" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Lot #</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $artwork->lot_number }}" type="text" id="text-input"
                                                name="lot_number" placeholder="Lot Number" class="form-control">
                                        </div>
                                    </div>

                                    <textarea name="page_description">{{ $artwork->description }}</textarea>
                                    <script>
                                        CKEDITOR.replace('page_description');
                                    </script>
                                    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>




                                    <input type="submit" name="submit" value="Update Page">
                                </form>
                            </div>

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
