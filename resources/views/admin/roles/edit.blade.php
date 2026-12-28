@extends('../admin.layout')
@section('title', 'Add Press')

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
                                <strong>Edit</strong> roles info
                            </div>
                            <div class="card-body card-block">
                                <form action="{{ route('admin.roles.update', $role->id) }}" method="post"
                                    enctype="multipart/form-data" class="form-horizontal">
                                    @method('PUT')
                                    {{ csrf_field() }}


                                    <div class="row form-group">
                                        <div class="col col-md-3">
                                            <label for="text-input" class=" form-control-label">Role Name</label>
                                        </div>
                                        <div class="col-12 col-md-9">
                                            <input type="text" id="text-input" value={{ $role->name }} name="name"
                                                placeholder="Name" class="form-control">
                                        </div>
                                    </div>


                                    <div class="row">
                                        @foreach ($permissions as $permission)
                                            {{-- @role('Super Admin') --}}
                                            <br><br>
                                            <div class="custom-control custom-checkbox">
                                                <input @if ($role->permissions->contains($permission->id)) ) checked @endif type="checkbox"
                                                    name="permissions[]" value="{{ $permission->name }}"
                                                    class="custom-control-input" id="{{ $permission->name }}">
                                                <label class="custom-control-label"
                                                    for="{{ $permission->name }}">{{ $permission->name }}</label>
                                            </div>

                                            {{-- @endrole --}}
                                        @endforeach
                                    </div>

                                    <input type="submit" name="submit" value="Update Role">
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
