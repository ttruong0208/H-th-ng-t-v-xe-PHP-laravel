<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class PaymentResultController extends Controller
{
    public function showPaymentResult($order_code)
    {
        $infoBooking = Booking::where(['order_code' => $order_code])->first();
        return view('payment.payment-result', compact('infoBooking'));
    }
}
