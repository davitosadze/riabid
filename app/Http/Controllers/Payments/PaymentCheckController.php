<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Zorb\BOGPayment\Facades\BOGPayment;
use App\Orders;
use App\Transaction;
use Log;
use SoapClient;
use Stevebauman\Location\Facades\Location;

class PaymentCheckController extends Controller
{
    public function __invoke(Request $req)
    {


        BOGPayment::checkAuth();
        BOGPayment::checkIpAllowed();

        $sub_total = 0;
        $description = "";

        if ($req->o_is_package) {
            $transaction_id = $req->o_transaction_id;
            $transaction = Transaction::find($transaction_id);

            if (!$transaction) {
                BOGPayment::sendError('check', 'Transaction couldn\'t be found with provided id');
            }

            $sub_total = $transaction->amount;
            $description = "პაკეტის შეძენა RiaBid -ზე";
        } else {
            $order_id = $req->o_order_id;
            $order = Orders::find($order_id);

            if (!$order) {
                BOGPayment::sendError('check', 'Order couldn\'t be found with provided id');
            }

            $sub_total = $order->subtotal * 100;
            $description = "ნივთის შეძენა RiaBid -ზე";
        }

        $trx_id = $req->trx_id;
        $currency_code = 840;
        $account_id = "POS18F09";

        BOGPayment::sendSuccess('check', [
            'amount' => $sub_total,
            'short_desc' => "Riabid",
            'long_desc' => $description,
            'trx_id' => $trx_id,
            'primary_trx_id' => $trx_id,
            'account_id' => $account_id,
            'currency' => $currency_code,
        ]);
    }
}
