@extends('../admin.layout')
@section('title', 'Edit User')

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
                                <form action="/admin/user/update/{{ $user->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="select" class=" form-control-label">User type</label>
                                        </div>
                                        <div class="selector_user col-12 col-md-9">
                                            <select name="user_type" id="select" class="form-control">
                                                <option value="0">Please select user type</option>
                                                <option value="1">Phisycal</option>
                                                <option value="2">Legal</option>

                                            </select>
                                        </div>
                                    </div>
                                    <script>
                                        $(".selector_user select").val("{{ $user->user_type }}");
                                    </script>



                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="select" class=" form-control-label">Account type</label>
                                        </div>
                                        <div class="selector col-12 col-md-9">
                                            <select name="account_type" id="select" class="form-control">
                                                <option value="0">Please select symbol</option>
                                                <option value="1">Buyer</option>
                                                <option value="2">Artist</option>
                                                <option value="3">Seller</option>
                                                <option value="4">Lander</option>
                                            </select>
                                        </div>
                                    </div>
                                    <script>
                                        $(".selector select").val("{{ $user->account_type }}");
                                    </script>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="select" class=" form-control-label">Role</label>
                                        </div>
                                        <div class="col-12 col-md-9">

                                            {{-- {{ $user->roles->first()->name }} --}}

                                            <select class="form-control" id="basicSelect" name="role">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}"
                                                        @foreach ($user->roles as $userRole)
                                        @if ($userRole->id == $role->id)
                                        selected
                                    @endif @endforeach>
                                                        {{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="name" placeholder="Name"
                                                value="{{ $user->name }}" class="form-control">
                                        </div>
                                    </div>




                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Lastname</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="lastname"
                                                value="{{ $user->lastname }}" placeholder="Lastname" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Email</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="email" value="{{ $user->email }}"
                                                placeholder="Email" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">IBAN</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="angarishis_nomeri"
                                                value="{{ $user->angarishis_nomeri }}" placeholder="IBAN"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Legal image (If
                                                legal)</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="file" name="legal_image" class="form-control">
                                            <br>
                                            Currently selected <img style="width: 200px;"
                                                src=" <?php echo url('/'); ?>/storage/gallery/{{ $user->legal_image }}"
                                                alt="">

                                        </div>
                                    </div>

                                    <input type="submit" name="submit" value="Update user">
                                </form>
                            </div>

                        </div>


                        <div class="card">
                            <div class="card-header">
                                <strong>Edit</strong> user password
                            </div>
                            <div class="card-body card-block">
                                <form action="/admin/user/change_password/{{ $user->id }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    {{ csrf_field() }}
                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Password</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" name="password" placeholder="Password"
                                                value="" class="form-control">

                                        </div>
                                    </div>
                                    <input type="submit" name="submit" value="Change password">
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
