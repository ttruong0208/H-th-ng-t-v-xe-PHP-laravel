<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\Booking;
use Carbon\Carbon;

class UpdateExpiredBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update expired bookings';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            Log::info('Đang kiểm tra các đơn đặt vé hết hạn...');

            $expiredBookings = Booking::whereDate('created_at', Carbon::today())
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

            Log::info('Đã cập nhật các đơn đặt vé hết hạn thành công.');

        } catch (\Exception $e) {
            Log::error('Lỗi khi cập nhật đơn đặt vé hết hạn: ' . $e->getMessage());

        }
    }
} 