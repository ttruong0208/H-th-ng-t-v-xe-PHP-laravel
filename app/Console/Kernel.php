<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\UpdateExpiredBookings;
use App\Console\Commands\UpdateExpiredBookingsTrain;

class Kernel extends ConsoleKernel
{
    /**
     * Danh sách commands được đăng ký
     */
    protected $commands = [
        UpdateExpiredBookings::class,
        UpdateExpiredBookingsTrain::class
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Check expired bookings
        $schedule->command('bookings:check-expired')->everyTwoMinutes(); // Kiểm tra mỗi 2 phút một lần để xử lý các booking hết hạn

        // Check expired bookings train
        $schedule->command('bookings:check-expired-train')->everyTwoMinutes();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}