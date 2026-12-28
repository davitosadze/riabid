@extends('../admin.layout')
@section('title', 'Edit Collection')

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
                                <strong>Update</strong> collection info
                            </div>
                            <div class="card-body card-block">
                                <form action="/admin/collections/update/{{ $collection->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}
                                    @method('PUT ')

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Collection Type</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <select id="collection_type_picker" data-placeholder="Select Collection Type"
                                                class=" form-control" name="collection_type">
                                                <option @if ($collection->collection_type == 0) selected @endif value="0">
                                                    Special</option>
                                                <option @if ($collection->collection_type == 1) selected @endif value="1">
                                                    Gallery</option>
                                            </select>

                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Collection Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value="{{ $collection->collection_name }}"
                                                name="collection_name" placeholder="Collection Name" class="form-control">
                                        </div>
                                    </div>





                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Date</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value="{{ $collection->date }}"
                                                name="date" placeholder="Date" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Address</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" value="{{ $collection->address }}" id="text-input"
                                                name="address" placeholder="Address" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Description</label>
                                        </div>
                                        <div class="col-12 col-md-9">


                                            <textarea name="description_ck" placeholder="Description" class="form-control" id="" cols="30"
                                                rows="3">{{ $collection->description }}</textarea>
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
                                            <label for="text-input" class=" form-control-label">Collection
                                                Image</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image" class="form-control">
                                        </div>
                                    </div>


                                    <img style="width:200px;" src="{{ $collection->image }}" />
                                    <br>
                                    <br>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Collection Logo</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" name="logo" class="form-control">
                                        </div>
                                    </div>

                                    <img style="width:200px;" src="{{ $collection->logo }}" />
                                    <br>
                                    <br>
                                    <div id="gallery_additional_fields">

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Collection
                                                    Title</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->collection_title }}" type="text"
                                                    id="text-input" name="collection_title"
                                                    placeholder="Collection Title" class="form-control">
                                            </div>
                                        </div>


                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Website</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->website }}" type="text" id="text-input"
                                                    name="website" placeholder="Website" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Instagram Link</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->instagram_link }}" type="text"
                                                    id="text-input" name="instagram_link" placeholder="Instagram Link"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Facebook Link</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->facebook_link }}" type="text"
                                                    id="text-input" name="facebook_link" placeholder="Facebook Link"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Twitter Link</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->twitter_link }}" type="text"
                                                    id="text-input" name="twitter_link" placeholder="Twitter Link"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Author</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->author }}" type="text" id="text-input"
                                                    name="author" placeholder="Author" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Category</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->category }}" type="text"
                                                    id="text-input" name="category" placeholder="Category"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Year</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input value="{{ $collection->year }}" type="text" id="text-input"
                                                    name="year" placeholder="Year" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Description 2</label>
                                            </div>
                                            <div class="col-12 col-md-9">

                                                <textarea name="description_2_ck" placeholder="Description" class="form-control" id="" cols="30"
                                                    rows="3">{{ $collection->description_2 }}</textarea>
                                                <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
                                                <script>
                                                    CKEDITOR.replace('description_2_ck');
                                                </script>
                                            </div>
                                        </div>

                                        <div class="row form-group">

                                            <div class="col col-md-6">
                                                <label for="text-input" class=" form-control-label">Gallery Images
                                                    (When
                                                    upload new images, olds will be deleted)
                                                </label>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <input multiple type="file" id="text-input" name="gallery_images[]"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        @foreach ($collection->getMedia('gallery-images') as $image)
                                            <img style="width:200px;" src="{{ $image->original_url }}" />
                                        @endforeach

                                        <br>
                                        <br>
                                        <div class="row form-group">
                                            <div class="col col-md-3">
                                                <label for="text-input" class=" form-control-label">Additional
                                                    File</label>
                                            </div>
                                            <div class="col-12 col-md-9">
                                                <input type="file" id="text-input" name="additional_file"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <center>
                                            @if ($collection->file)
                                                <a href="{{ $collection->file }}">Additional File</a>
                                                <br>
                                            @endif
                                        </center>

                                    </div>
                                    <input type="submit" name="submit" value="Update Press">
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
    <script>
        $("#gallery_additional_fields").hide();
        var selectedVal = $("#collection_type_picker option:selected").val();
        if (selectedVal == 1) {
            $("#gallery_additional_fields").show();
        }
        $("#collection_type_picker").on('change', function() {
            var selectedVal = $("#collection_type_picker option:selected").val();
            if (selectedVal == 1) {
                $("#gallery_additional_fields").show();
            } else {
                $("#gallery_additional_fields").hide();

            }

        })
    </script>


@endsection
