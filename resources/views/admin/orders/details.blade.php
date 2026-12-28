@extends('admin.layout')
@section('title', 'Order Details')

@section('content')

    <!-- MAIN CONTENT-->
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">



                <!--       <form action="/payorder/2" method="GET">
                              @csrf
                              <input type="submit" name="submit" value="Pay Order">
                          </form> -->

                @if (session()->has('message'))
                    <div class="alert alert-success">
                        {{ session()->get('message') }}
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-12">
                        <!-- DATA TABLE -->
                        <h3 class="title-5 m-b-35">Order Details</h3>
                        <div class="table-data__tool">

                        </div>

                        <h3>User: {{ $order->name }}</h3>
                        <h3>Email: {{ $order->email }}</h3>
                        <h3>Shipping Price: {{ $order->shipping_price }}</h3>
                        <h3>Total: {{ $order->subtotal }}</h3>
                        {{-- <h3>BANK: {{ $order->angarishis_nomeri }}</h3> --}}
                        <br>
                        <h3>Full Name: {{ $address->full_name }}</h3>
                        <h3>Address 1: {{ $address->address_1 }}</h3>
                        <h3>Address 2: {{ $address->address_2 }}</h3>
                        <h3>Country: {{ $address->country }}</h3>
                        <h3>City: {{ $address->city }}</h3>
                        <h3>State: {{ $address->state }}</h3>
                        <h3>Zip: {{ $address->zip }}</h3>
                        <h3>Mobile: {{ $address->mobile }}</h3>



                        <div class="table-responsive table-responsive-data2">
                            <table class="table table-data2">
                                <thead>

                                    <tr>

                                        <th>id</th>
                                        <th>title</th>
                                        <th>is gift</th>

                                        <th>image</th>

                                        <th>price</th>


                                    </tr>

                                </thead>
                                <tbody>
                                    @foreach ($order_items as $item)
                                        <tr class="tr-shadow">

                                            <td>{{ $item->id }}</td>
                                            <td>{{ $item->title }}</td>
                                            <td><b class="btn btn-primary">
                                                    @if ($item->is_gift)
                                                        Yes
                                                    @else
                                                        No
                                                    @endif

                                                </b></td>

                                            <td><img style="width: 150px;" src="{{ $item->image }}"></td>


                                            <td>{{ $item->price }}</td>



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
                            <p>Copyright © 2020 RiBid. All rights reserved.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
