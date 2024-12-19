<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\BookingTrain;
use Carbon\Carbon;

class UpdateExpiredBookingsTrain extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:check-expired-train';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update expired bookings train';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            Log::info('Đang kiểm tra các đơn đặt vé tàu hết hạn...');

            $expiredBookings = BookingTrain::whereDate('created_at', Carbon::today())
                ->where('expires_at', '<=', Carbon::now())
                ->where(function($query) {
                    $query->where('status', config('apps.common.status_booking.pending'))
                          ->orWhere('status', config('apps.common.status_booking.reserve')); 
                })
            ->get();

            foreach ($expiredBookings as $booking) {
                $booking->status = config('apps.common.status_booking.expired');
                $booking->save();
            }

            Log::info('Đã cập nhật các đơn đặt vé tàu hết hạn thành công.');

        } catch (\Exception $e) {
            Log::error('Lỗi khi cập nhật đơn đặt vé tàu hết hạn: ' . $e->getMessage());
        }
    }
} 