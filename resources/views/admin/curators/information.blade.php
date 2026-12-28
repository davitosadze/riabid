@extends('../admin.layout')
@section('title', 'Edit Information')

@section('content')

    <!-- MAIN CONTENT-->
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"
                    integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ=="
                    crossorigin="anonymous"></script>

                <div class="row">

                    <div class="col-md-12">

                        @foreach ($errors->all() as $error)
                            <div class="alert alert-danger">
                                {{ $error }}
                            </div>
                        @endforeach

                        <div class="card">
                            <div class="card-header">
                                <strong>Edit</strong> user info
                            </div>



                            <div class="card-body card-block">
                                <form action="/admin/curators/update-information" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}



                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="curator_name" placeholder="Name"
                                                value='{{ $user->curatorBiography ? $user->curatorBiography->curator_name : '' }}'
                                                class="form-control">
                                        </div>
                                    </div>


                                    <textarea name="curator_biography">
                                        {{ $user->curatorBiography ? $user->curatorBiography->curator_biography : '' }}
                                    </textarea>
                                    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>

                                    <script>
                                        CKEDITOR.replace('curator_biography');
                                    </script>

                                    <br>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Image</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" id="text-input" name="image" class="form-control">
                                        </div>
                                    </div>
                                    <br>
                                    <center>
                                        <img style="width:150px"
                                            src="{{ $user->curatorBiography ? $user->curatorBiography->image : '' }} "
                                            alt="">
                                    </center>


                                    <input type="submit" name="submit" value="Update">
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
