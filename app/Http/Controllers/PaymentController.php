<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingTrain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function showPaymentPage()
    {
        if (session('info_booking') == null) {
            return redirect()->back();
        }

        $dataSeat = json_decode(session('info_booking')['dataTo'], true);
        $dataSeat_from = json_decode(session('info_booking')['dataFrom'], true);
        // Trả về view `payments.payment`
        $response = Http::post('https://api.vietqr.io/v2/generate', [
            'accountNo' => "0021000337309",
            'accountName' => 'NGUYEN THE TRINH',
            'acqId' => 970436,
            'amount' => session('order_price'),
            'addInfo' => session('order_code'),
            'format' => 'text',
            'template' => 'compact'
        ]);
        $qr_code = "";
        if ($response->successful()) {
            $qr_code = $response['data']['qrDataURL'];
        } else {
            $qr_code = "https://img.vietqr.io/image/VCB-0021000337309-compact.png?amount=" . session('order_price') . "&addInfo=" . session('order_code');
        }

        session([
            'qr_code' => $qr_code,
        ]);

        return view('payment.payment', compact('dataSeat', 'qr_code','dataSeat_from'));
    }

    public function showPaymentTrainPage()
    {
        $bookingData = session('train_booking');
        [$departure_place, $arrival_place] = Str::of($bookingData['data_order']['name'])->explode(' - ');
        // Trả về view `payments.payment`
        $response = Http::post('https://api.vietqr.io/v2/generate', [
            'accountNo' => "0021000337309",
            'accountName' => 'NGUYEN THE TRINH',
            'acqId' => 970436,
            'amount' => session('train_booking')['order_price'],
            'addInfo' => session('train_booking')['order_code'],
            'format' => 'text',
            'template' => 'compact'
        ]);
        $qr_code = "";
        if ($response->successful()) {
            $qr_code = $response['data']['qrDataURL'];
        } else {
            $qr_code = "https://img.vietqr.io/image/VCB-0021000337309-compact.png?amount=" . session('train_booking')['order_price'] . "&addInfo=" . session('train_booking')['order_code'];
        }

        session([
            'qr_code' => $qr_code,
        ]);

        return view('payment.payment_train', array_merge(["qr_code" => $qr_code, 'start_point' => $departure_place, 'end_point' => $arrival_place], $bookingData));
    }

    public function showPaymentResult($order_code)
    {
        // Xóa session liên quan đến train_booking
        session()->forget('train_booking');
    
        // Kiểm tra order_code trong bảng booking trước
        $infoBooking = Booking::where('order_code', $order_code)->first();
    
        // Nếu không tìm thấy trong bảng booking, kiểm tra trong bảng booking_train
        if (!$infoBooking) {
            $infoBooking = BookingTrain::where('order_code', $order_code)->first();
        }
    
        // Kiểm tra nếu vẫn không tìm thấy, trả về view với thông báo lỗi
        if (!$infoBooking) {
            return view('payment.payment-result', ['infoBooking' => null, 'error' => 'Order code not found.']);
        }
    
        // Nếu tìm thấy, trả về view với dữ liệu
        return view('payment.payment-result', compact('infoBooking'));
    }
}
