<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Zorb\BOGPayment\Facades\BOGPayment;
use Log;

class PaymentController extends Controller
{
    public function __invoke($order_id)
    {
        return BOGPayment::redirect([
            'o.order_id' => $order_id,
        ], false);
    }

    public function __invokePackagePayment($package_id)
    {
    }


    public function success()
    {
        return redirect("https://riabid.com/");
    }

    public function fail()
    {
        return redirect("https://riabid.com/");
    }
}
