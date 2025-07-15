<?php

use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\BlogControllers;
use App\Http\Controllers\Auth\InfoController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Middleware\CheckLoginAdminMiddleware;
use App\Http\Controllers\admin\AuthAdminController;
use App\Http\Middleware\AuthMiddleware;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\admin\AdminBookingController;
use App\Http\Controllers\admin\ControllerPayment;
use App\Http\Controllers\admin\AdminInfoController;
use App\Http\Controllers\admin\AdminFqaController;
use App\Http\Controllers\AIController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Http\Controllers\FqaController;
use App\Http\Controllers\Sunworld\SunworldSearchController;
use App\Http\Controllers\admin\AdminSettingController;

# Admin page
Route::post('/admin/auth/login', [AuthAdminController::class, 'doLogin'])->name('admin.auth.login');
Route::get('/admin/login', [AuthAdminController::class, 'index'])->name('admin.login.index');

Route::middleware('auth.admin')->prefix('/admin')->group(function () {
    Route::get('/', function () {
        return view('admin/dashboard');
    })->name('admin');
    #login admin
    Route::get('/auth/logout', [AuthAdminController::class, 'doLogout'])->name('admin.auth.logout');
    Route::get('/', [AdminBookingController::class, 'bookingOverview'])->name('admin');
    
    Route::prefix('/user')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/create', [UserController::class, 'create'])->name('admin.user.create');
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::delete('/delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
        Route::get('/show/{id}', [UserController::class, 'show']);
    });

    Route::prefix('/user-tool')->group(function () {
        Route::get('/', [UserController::class, 'getListUser'])->name('admin.user.tool');
        Route::get('/create', [UserController::class, 'createUserTool'])->name('admin.user.tool.create');
        Route::post('/store', [UserController::class, 'storeUserTool'])->name('admin.user.tool.store');
        Route::get('/edit/{id}', [UserController::class, 'editUserTool'])->name('admin.user.tool.edit');
        Route::put('/update/{id}', [UserController::class, 'updateUserTool'])->name('admin.user.tool.update');
        Route::delete('/delete/{id}', [UserController::class, 'deleteUserTool'])->name('admin.user.tool.delete');
        Route::get('/show/{id}', [UserController::class, 'showUserTool']);
        Route::post('/check-payment', [UserController::class, 'checkPaymentTool'])->name('admin.user.tool.checkPayment');
        Route::get('/get-data-transaction-table', [UserController::class, 'showDataToolTransactionsTable'])->name('admin.user.tool.dataTransactionTable');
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

    // Settings page
    Route::prefix('/settings')->group(function () {
        Route::get('/', [AdminSettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/save', [AdminSettingController::class, 'save'])->name('admin.settings.save');
    });

    Route::prefix('/booking')->group(function () {
        Route::get('/bus-train/{param}', [AdminBookingController::class, 'index'])->name('admin.booking');
        Route::get('/get-data-table/{type}', [AdminBookingController::class, 'showDataTable'])->name('admin.booking.dataTable');
        Route::get('/get-data-transaction-table', [AdminBookingController::class, 'showDataTransactionsTable'])->name('admin.booking.dataTransactionTable');
        Route::get('/get-data-train-table', [AdminBookingController::class, 'showDataTrainTable'])->name('admin.booking.dataTrainTable');
        Route::get('/bus/{id}', [AdminBookingController::class, 'show'])->name('admin.booking.detail');
        Route::get('/edit/{id}', [AdminBookingController::class, 'edit'])->name('admin.booking.edit');
        Route::post('/update/{id}', [AdminBookingController::class, 'update'])->name('admin.booking.update');
        Route::post('/cancel', [AdminBookingController::class, 'cancel'])->name('admin.booking.cancel');
        Route::get('/train', [AdminBookingController::class, 'showTrainIndex'])->name('admin.booking.train');
        Route::get('/sunworld', [AdminBookingController::class, 'showSunworldIndex'])->name('admin.booking.sunworld');
        Route::get('/sunworld-detail/{id}', [AdminBookingController::class, 'showSunworldDetailByCode'])->name('admin.booking.sunworld.detail');
        Route::get('/get-data-sunworld-table', [AdminBookingController::class, 'showDataSunworldTable'])->name('admin.booking.dataSunworldTable');
        Route::post('/sunworld-export-ticket/{code}', [AdminBookingController::class, 'exportTicketSunworld'])->name('admin.booking.exportTicket');
        Route::get('/sunworld-download-pdf/{code}', [AdminBookingController::class, 'downloadPdfSunworld'])->name('admin.booking.downloadPdf');
        Route::post('/sunworld-send-email/{code}', [AdminBookingController::class, 'sendEmailSunworld'])->name('admin.booking.sendEmail');
        Route::delete('/sunworld-delete/{code}', [AdminBookingController::class, 'deleteBookingSunworld'])->name('admin.booking.deleteBookingSunworld');
        // Route::get('/sunworld/auto-deposit', [AdminBookingController::class, 'autoDepositSunworld'])->name('admin.booking.sunworld.autoDeposit');
        Route::get('train-detail/{id}', [AdminBookingController::class, 'showTrainDetail']);
        Route::get('/edit-train/{id}', [AdminBookingController::class, 'editTrain'])->name('admin.booking.editTrain');
        Route::post('/update-train/{id}', [AdminBookingController::class, 'updateTrain'])->name('admin.booking.updateTrain');
    });
    Route::get('/booking-overview', [ControllerPayment::class, 'index'])->name('admin.booking.overview');

    // Qas
    Route::prefix('/qas')->group(function () {
        Route::get('/', [AdminFqaController::class, 'index'])->name('admin.qas.index');
        Route::get('/fetch-data-category', [AdminFqaController::class, 'fetchDataCategory'])->name('admin.qasCategory.fetchDataCategory');
        Route::get('/edit-category/{id}', [AdminFqaController::class, 'editCategory'])->name('admin.qasCategory.edit');
        Route::post('/update-category', [AdminFqaController::class, 'updateCategory'])->name('admin.qasCategory.update');
        Route::delete('/delete-category/{id}', [AdminFqaController::class, 'deleteCategory'])->name('admin.qasCategory.delete');
        Route::post('/category/store', [AdminFqaController::class, 'storeCategory'])->name('admin.qasCategory.store');

        Route::get('/fetch-data-question', [AdminFqaController::class, 'indexQuestion'])->name('admin.qasQuestion.index');
        Route::post('/store-question', [AdminFqaController::class, 'storeQuestion'])->name('admin.qasQuestion.store');
        Route::post('/import-question', [AdminFqaController::class, 'importQuestion'])->name('admin.qasQuestion.import');
        Route::get('/edit-question/{id}', [AdminFqaController::class, 'editQuestion'])->name('admin.qasQuestion.edit');
        Route::post('/update-question', [AdminFqaController::class, 'updateQuestion'])->name('admin.qasQuestion.update');
        Route::delete('/delete-question/{id}', [AdminFqaController::class, 'deleteQuestion'])->name('admin.qasQuestion.delete');

        Route::post('/send-question-ai', [AdminFqaController::class, 'sendQuestionAi'])->name('admin.qasQuestion.sendQuestionAi');
    });
    Route::get('/account/info', [AdminInfoController::class, 'index'])->name('account.info');
    Route::post('/admin/account/change-password', [AdminInfoController::class, 'changePassword'])->name('admin.account.change_password');
    Route::get('/booking/sunworld-booking-quantity', [AdminBookingController::class, 'getBookingQuantity']);
    Route::get('/booking/sales-by-category', [AdminBookingController::class, 'salesByCategory']);
});
// API routes for profile management
Route::post('/api/admin/profile/avatar', [AdminInfoController::class, 'uploadAvatar'])->name('admin.profile.avatar');
Route::put('/api/admin/profile/password', [AdminInfoController::class, 'changePasswordApi'])->name('admin.profile.password');

Route::get('/', [RouteController::class, 'planeRouteSearch'])->name('home');
Route::get('/index', [RouteController::class, 'index'])->name('home.index');

Route::get('bai-viet/{slug}', [BlogControllers::class, 'show'])->name('blog.content');

Route::post('/upload-image', [ImageUploadController::class, 'store'])->name('upload.image');
Route::get('/test', [TestController::class, 'test']);

#Search route
Route::prefix('/route-search')->group(function () {
    Route::get('/xe-khach',  [RouteController::class, 'busRouteSearch'])->name('route.search.bus');
    Route::get('/tau-hoa', [RouteController::class, 'trainRouteSearch'])->name('route.search.train');
    Route::get('/sort-tau-hoa', [RouteController::class, 'trainRouteSort'])->name('route.sort.train');
    Route::get('/may-bay', [RouteController::class, 'planeResultSearch'])->name('route.search.plane');
});
Route::get('/api/search/xe-khach', [RouteController::class, 'busListRouteSearch'])->name('bus.list.search');

Route::match(['get', 'post'], '/bookingconfirmation/ve-tau',  [BookingController::class, 'bookingConfirmationTrain'])->name('booking.train');
Route::post('/train/release-seat',  [BookingController::class, 'unlockSeat']);
Route::post('/bookingconfirmation/ve-xe-khach',  [BookingController::class, 'index']);
Route::post('/bookingconfirmation/ve-xe-khach/return-route ',  [BookingController::class, 'setDataSeat']);
Route::post('/booking-payment',  [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/refund-mechanism/{order_code}',  [BookingController::class, 'getMechanismRefund'])->name('booking.refund.mechanism');
Route::post('/booking/refund-mechanism/{order_code}',  [BookingController::class, 'postMechanismRefund'])->name('booking.refund.mechanism.post');
Route::post('/update-booking', [BookingController::class, 'updateBookingStatus'])->name('booking.update');
Route::post('/booking-payment/ve-tau',  [BookingController::class, 'storeTrain'])->name('booking.train.store');
Route::post('/update-booking/ve-tau', [BookingController::class, 'updateBookingTrainStatus'])->name('booking.train.update');

//payment
Route::get('/payment', [PaymentController::class, 'showPaymentPage'])->name('payment');
Route::get('/payment/ve-tau', [PaymentController::class, 'showPaymentTrainPage'])->name('payment.train');
Route::get('/payment-result/{oder_code}', [PaymentController::class, 'showPaymentResult'])->name('payment.result');

# user login
Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/add-phone', [AuthController::class, 'addPhone'])->name('auth.addPhone');
Route::middleware('web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


#Account information
Route::middleware('auth')->prefix('/tai-khoan')->group(function () {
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
// AI
Route::get('/ai', [AIController::class, 'index'])->name('ai.index');
// Faq
Route::get('/hoi-dap', [FqaController::class, 'showFaq'])->name('faq');
Route::get('/ajax-get-faq', [FqaController::class, 'showFaqDetail']);
Route::get('/search-faq', [FqaController::class, 'search'])->name('faq.search');


//Delete Session and Back
Route::post('/clear-session-back', [BookingController::class, 'ClearSessionAndBack'])->name('clear.session.back');

//Route SunWorld
Route::get('/route-search/sunworld', [SunworldSearchController::class, 'index'])->name('sunworld.index');
Route::prefix('/sunworld')->name('sunworld.')->group(function () {
    Route::post('/get-product-list', [SunworldSearchController::class, 'getProductList'])->name('product.get');
    Route::get('/product', [SunworldSearchController::class, 'showProductList'])->name('product.list');
    Route::post('/create-booking', [SunworldSearchController::class, 'createBooking'])->name('booking.create');
    Route::get('/result-booking/{order_code}', [SunworldSearchController::class, 'resultBooking'])->name('booking.result');
});
Route::post('/check-stock', [SunworldSearchController::class, 'checkStock'])->name('check.stock');
