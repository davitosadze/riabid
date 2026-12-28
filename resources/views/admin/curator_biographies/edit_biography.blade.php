@extends('../admin.layout')
@section('title', 'Edit Biography')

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
                                <strong>Edit</strong> biography info
                            </div>
                            <div class="card-body card-block">
                                <form action="/admin/curator-biographies/update/{{ $biography->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Curator</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <select name="curator_id" class="form-control" id="">

                                                @foreach ($curators as $curator)
                                                    <option @if ($biography->curator_id == $curator->id) selected @endif
                                                        value="{{ $curator->id }}">{{ $curator->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Curator Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $biography->curator_name }}" type="text" id="text-input"
                                                name="curator_name" placeholder="Curator Name" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Biography</label>
                                        </div>
                                        <div class="col-12 col-md-9">

                                            <textarea name="curator_biography" placeholder="Curator Biography" class="form-control" id="" cols="30"
                                                rows="3">{{ $biography->curator_biography }}</textarea>
                                            <script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
                                            <script>
                                                CKEDITOR.replace('curator_biography');
                                            </script>
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Instagram Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $biography->instagram_link }}" type="text" id="text-input"
                                                name="instagram_link" placeholder="Instagram Link" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Facebook Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $biography->facebook_link }}" type="text" id="text-input"
                                                name="facebook_link" placeholder="Facebook Link" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Twitter Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $biography->twitter_link }}" type="text" id="text-input"
                                                name="twitter_link" placeholder="Twitter Link" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Website Link</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input value="{{ $biography->website }}" type="text" id="text-input"
                                                name="website" placeholder="Website Link" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Curator Image</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image" class="form-control">
                                        </div>
                                    </div>
                                    <center>
                                        <img src="{{ $biography->image }}" style="width: 250px" alt="">
                                    </center>
                                    <br>
                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Additional File</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="additional_file"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <center>
                                        @if ($biography->file)
                                            <a href="{{ $biography->file }}">Additional File</a>
                                            <br>
                                        @endif
                                    </center>

                                    <input type="submit" name="submit" value="Update Press">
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
