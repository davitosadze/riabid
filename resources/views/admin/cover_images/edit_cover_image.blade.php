@extends('../admin.layout')
@section('title', 'Update Cover Image')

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
                                <strong>Edit</strong> cover image
                            </div>
                            <div class="card-body card-block">
                                <form action="/admin/cover-images/{{ $image->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}
                                    @method('PUT')

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Title</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" value="{{ $image->title }}" placeholder="Title"
                                                id="text-input" name="title" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Category</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" value="{{ $image->category }}" placeholder="Category"
                                                id="text-input" name="category" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Author</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" value="{{ $image->author }}" placeholder="Author"
                                                id="text-input" name="author" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Year</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" value="{{ $image->year }}" placeholder="Year"
                                                id="text-input" name="year" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" placeholder="Link" value="{{ $image->link }}"
                                                id="text-input" name="link" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Cover Image Desktop</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image_desktop" class="form-control">
                                        </div>
                                    </div>
                                    <img style="width:200px; text-align:center;" src="{{ $image->image_link }}" />


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Cover Image Mobile</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image_mobile" class="form-control">
                                        </div>
                                    </div>

                                    <img style="width:200px; text-align:center;" src="{{ $image->image_link_mobile }}" />


                                    <br>
                                    <br>

                                    <input type="submit" name="submit" value="Update Image">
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
