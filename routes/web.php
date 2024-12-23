<?php

use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\BlogControllers;
use App\Http\Controllers\Auth\InfoController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Middleware\CheckLoginAdminMiddleware;
use App\Http\Controllers\admin\AuthAdminController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\PaymentController;
// use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\admin\AdminBookingController;
use App\Http\Controllers\admin\ControllerPayment;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;


# Admin page
Route::prefix('/admin')->group(function () {
    Route::get('/', function () {
        return view('admin/dashboard');
    })->name('admin')->middleware(AuthMiddleware::class);
    #login admin
    Route::get('/login', [AuthAdminController::class, 'index'])->name('admin.login.index')->middleware(CheckLoginAdminMiddleware::class);
    Route::post('/doLogin', [AuthAdminController::class, 'doLogin'])->name('admin.doLogin');
    Route::get('/doLogout', [AuthAdminController::class, 'doLogout'])->name('admin.doLogout');

    Route::prefix('/user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/create', [UserController::class, 'create'])->name('admin.user.create');
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
        Route::get('/show/{id}', [UserController::class, 'show']);
    });

    Route::prefix('/blogs')->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('admin.blogs.index');
        Route::post('/', [BlogController::class, 'store'])->name('admin.blogs.store');
        Route::get('/show/{id}', [BlogController::class, 'show'])->name('blogs.show');
        Route::get('/create', [BlogController::class, 'create'])->name('admin.blogs.create');
        Route::get('/edit/{id}', [BlogController::class, 'edit'])->name('admin.blogs.edit');
        Route::put('/update/{id}', [BlogController::class, 'update'])->name('admin.blogs.update');
        Route::delete('/destroy/{id}', [BlogController::class, 'destroy'])->name('admin.blogs.destroy');
        Route::get('/{id}', [BlogController::class, 'show'])->name('admin.blogs.show');
    });
    Route::get('/vexeretip', [BlogController::class, 'index'])->name('admin.vexeretip.index');
    Route::get('/news', [BlogController::class, 'index'])->name('admin.news.index');

    // Banner
    Route::prefix('/banner')->group(function () {
        Route::get('/', [ImageUploadController::class, 'showBanner'])->name('admin.banner');
        Route::post('/update', [ImageUploadController::class, 'updateBanner'])->name('admin.banner.update');
    });

    // Slider
    Route::prefix('/slider')->group(function () {
        Route::get('/', [ImageUploadController::class, 'showSlider'])->name('admin.slider');
        Route::post('/update', [ImageUploadController::class, 'updateSlider'])->name('admin.slider.update');
    });

    Route::prefix('/booking')->group(function () {
        Route::get('/bus-train/{param}', [AdminBookingController::class, 'index'])->name('admin.booking');
        Route::get('/get-data-table/{type}', [AdminBookingController::class, 'showDataTable'])->name('admin.booking.dataTable');
        Route::get('/get-data-transaction-table', [AdminBookingController::class, 'showDataTransactionsTable'])->name('admin.booking.dataTransactionTable');
        Route::get('/get-data-train-table', [AdminBookingController::class, 'showDataTrainTable'])->name('admin.booking.dataTrainTable');
        Route::get('/bus/{id}', [AdminBookingController::class, 'show'])->name('admin.booking.detail');
        Route::get('/edit/{id}', [AdminBookingController::class, 'edit'])->name('admin.booking.edit');
        Route::post('/update/{id}', [AdminBookingController::class, 'update'])->name('admin.booking.update');
        Route::get('/train', [AdminBookingController::class, 'showTrainIndex'])->name('admin.booking.train');
        Route::get('train-detail/{id}', [AdminBookingController::class, 'showTrainDetail']);
        Route::get('/edit-train/{id}', [AdminBookingController::class, 'editTrain'])->name('admin.booking.editTrain');
        Route::post('/update-train/{id}', [AdminBookingController::class, 'updateTrain'])->name('admin.booking.updateTrain');
    });
    Route::get('/booking-overview', [ControllerPayment::class, 'index'])->name('admin.booking.overview');
});

Route::get('/', [RouteController::class, 'planeRouteSearch'])->name('home');
// Route::get('/index', [RouteController::class, 'index'])->name('home.index');

Route::get('bai-viet/{slug}', [BlogControllers::class, 'show'])->name('blog.content');

Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');
Route::get('/test', [TestController::class, 'test']);

#Search route
Route::prefix('/route-search')->group(function () {
    Route::get('/xe-khach',  [RouteController::class, 'busRouteSearch'])->name('route.search.bus');
    Route::get('/tau-hoa', [RouteController::class, 'trainRouteSearch'])->name('route.search.train');
    Route::post('/sort-tau-hoa', [RouteController::class, 'trainRouteSort'])->name('route.sort.train');
    Route::get('/may-bay', [RouteController::class, 'planeRouteSearch'])->name('route.search.plane');
});
Route::get('/api/search/xe-khach', [RouteController::class, 'busListRouteSearch'])->name('bus.list.search');

// Proxy cho file script
Route::get('/proxy-script', function () {
    $scriptUrl = 'https://flight.sbaygroup.com/widget-search-flight.js';

    try {
        $response = Http::get($scriptUrl);
        // Thay thế nội dung URL trong script
        $content = str_replace(
            'https://flight.sbaygroup.com',
            '/proxy-url?url=https://flight.sbaygroup.com',
            $response->body()
        );

        return response($content, $response->status())
            ->header('Content-Type', 'application/javascript');
    } catch (\Exception $e) {
        return response("Error fetching script: " . $e->getMessage(), 500);
    }
});

// Proxy để gọi các URL khác
Route::get('/proxy-url', function (Request $request) {
    $targetUrl = $request->query('url');

    if (!$targetUrl) {
        return response("Missing URL parameter.", 400);
    }

    $cacheKey = 'proxy_url_' . md5($targetUrl);
    return Cache::remember($cacheKey, now()->addMinutes(30), function () use ($targetUrl) {
        try {
            $response = Http::get($targetUrl);
            return response($response->body(), $response->status())
                ->header('Content-Type', $response->header('Content-Type', 'application/json'));
        } catch (\Exception $e) {
            return response("Error fetching URL: " . $e->getMessage(), 500);
        }
    });
});

Route::match(['get', 'post'], '/bookingconfirmation/ve-tau',  [BookingController::class, 'bookingConfirmationTrain'])->name('booking.train');
Route::post('/train/release-seat',  [BookingController::class, 'unlockSeat']);
Route::post('/bookingconfirmation/ve-xe-khach',  [BookingController::class, 'index']);
Route::post('/bookingconfirmation/ve-xe-khach/return-route ',  [BookingController::class,'setDataSeat']);
Route::post('/booking-payment',  [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/refund-mechanism/{order_code}',  [BookingController::class, 'getMechanismRefund'])->name('booking.refund.mechanism');
Route::post('/update-booking', [BookingController::class, 'updateBookingStatus'])->name('booking.update');
Route::post('/booking-payment/ve-tau',  [BookingController::class, 'storeTrain'])->name('booking.train.store');
Route::post('/update-booking/ve-tau', [BookingController::class, 'updateBookingTrainStatus'])->name('booking.train.update');

//payment
Route::get('/payment', [PaymentController::class, 'showPaymentPage'])->name('payment');
Route::get('/payment/ve-tau', [PaymentController::class, 'showPaymentTrainPage'])->name('payment.train');
Route::get('/payment-result/{oder_code}', [PaymentController::class, 'showPaymentResult'])->name('payment.result');

# user login
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/add-phone', [GoogleController::class, 'addPhone'])->name('auth.addPhone');

#Account information
Route::middleware(['auth.google'])->prefix('/tai-khoan')->group(function () {
    Route::get('/thong-tin', [InfoController::class, 'index'])->name('auth.info');
    Route::get('/thanh-vien', [InfoController::class, 'membership'])->name('auth.membership');
    Route::get('/ve-cua-toi', [InfoController::class, 'getBookingInfo'])->name('auth.ticket');
    Route::get('/ve-tau-cua-toi', [InfoController::class, 'getBookingTrainInfo'])->name('auth.ticket.train');
    Route::get('/uu-dai', [InfoController::class, 'reward'])->name('auth.reward');
    Route::get('/the-cua-toi', [InfoController::class, 'card'])->name('auth.card');
    Route::get('/nhan-xet', [InfoController::class, 'review'])->name('auth.review');
    Route::get('/dang-xuat', [InfoController::class, 'logout'])->name('auth.logout');
});


// loading page
Route::get('/load-content', function () {
    return view('components._loading'); // Trả về file Blade cần include
});
//update profile
Route::post('/tai-khoan/thong-tin/update_profile', [InfoController::class, 'update_profile'])->name('update_profile');
