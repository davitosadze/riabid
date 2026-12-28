<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Zorb\BOGPayment\Facades\BOGPayment;
use App\Orders;
use App\Artwork;
use App\OrderItems;
use Mail;
use App\Jobs\FinishOrder;
use App\Models\User;
use App\Transaction;
use Log;

class PaymentRegisterController extends Controller
{
    public function __invoke(Request $req)
    {
        Log::warning($req);

        BOGPayment::checkAuth();
        BOGPayment::checkIpAllowed();

        if ($req->o_is_package) {
            $transaction_id = $req->o_transaction_id;
            $transaction = Transaction::find($transaction_id);
            $error_message = 'Transaction couldn\'t be found with provided id';
        } else {
            $order_id = $req->o_order_id;
            $order = Orders::find($order_id);
            $error_message = 'Order couldn\'t be found with provided id';
        }

        if (empty($req->result_code)) {
            BOGPayment::sendError('register', 'Result code has not been provided');
        }

        if ((int)$req->result_code === 1) {
            if (isset($transaction)) {
                $transaction->status = 1;
                if ($transaction->user_id) {
                    $user = User::find($transaction->user_id);
                    $user->package_id = $transaction->package_id;
                    $user->save();
                }

                $transaction->save();
            } else {
                $order->status = 1;
                $order->save();
                $orderItems = OrderItems::where("order_id", $order_id)->get();
                foreach ($orderItems as $item) {
                    $artwork = Artwork::find($item->artwork_id);
                    $artwork->is_sold = 1;
                    $artwork->owner = $item->user_id;
                    $artwork->save();
                    dispatch(new FinishOrder($artwork->user_id, $artwork->owner, $artwork->id));
                }
            }
        } else {
        }

        BOGPayment::sendSuccess('register');
    }
}
