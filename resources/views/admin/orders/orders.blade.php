@extends('admin.layout')
@section('title', 'Orders')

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
                        <h3 class="title-5 m-b-35">Orders</h3>
                        <div class="table-data__tool">

                        </div>
                        <div class="table-responsive table-responsive-data2">

                            <table id="orders" class="table table-data2" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>id</th>
                                        <th>user</th>
                                        <th>is paid</th>
                                        <th>sub total</th>
                                        <th>shipping_price</th>
                                        <th>actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr class="tr-shadow">

                                            <td>{{ $order->id }}</td>
                                            <td>{{ $order->email }}</td>
                                            <td>
                                                <?php
                                                if ($order->status == 0) {
                                                    echo 'No';
                                                } elseif ($order->status == 1) {
                                                    echo 'Yes';
                                                }
                                                
                                                ?>

                                            </td>
                                            <td>{{ $order->subtotal }}$</td>
                                            <td>{{ $order->shipping_price }}$</td>
                                            <td><a href="/admin/order/{{ $order->id }}">Details</td>

                                        </tr>
                                    @endforeach


                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>id</th>
                                        <th>user</th>
                                        <th>is paid</th>
                                        <th>sub total</th>
                                        <th>actions</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <script>
                                $(document).ready(function() {
                                    $('#orders').DataTable();
                                });
                            </script>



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
