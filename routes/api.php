<?php

use App\Http\Controllers\admin\AdminSettingController;
use App\Http\Controllers\BookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\admin\UserController;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    // Your API routes here
    // api AI Financy
    Route::prefix('/v1/ai')->name('ai.')->group(function () {
        Route::prefix('/thread')->name('thread.')->group(function () {
            Route::get('/history', [AIController::class, 'getThreads'])->name('list');
            Route::post('/create', [AIController::class, 'createThread'])->name('create');
            // Route::get('/history', [AIController::class, 'getHistory'])->name('history');
            Route::get('/new', [AIController::class, 'reNewThread'])->name('renew');
            Route::delete('/{thread_id}', [AIController::class, 'deleteThread'])->name('delete');
        });

        Route::prefix('/messages')->name('messages.')->group(function () {
            Route::get('/{threadId}', [AIController::class, 'getListMessage'])->name('list');
            Route::post('/send', [AIController::class, 'sendMessage'])->name('send');
        });

        Route::prefix('/assistant')->name('assistant.')->group(function () {
            Route::post('/create', [AIController::class, 'createAsssistant'])->name('create');
            Route::get('/list', [AIController::class, 'getListAssistants'])->name('list');
            Route::get('/{assistant_id}', [AIController::class, 'getAssistant'])->name('get');
            Route::put('/{assistant_id}', [AIController::class, 'modifyAssistant'])->name('modify');
            Route::delete('/{assistant_id}', [AIController::class, 'deleteAssistant'])->name('delete');
        });

        Route::prefix('/files')->name('files.')->group(function () {
            Route::post('/upload', [AIController::class, 'uploadFile'])->name('upload');
            Route::delete('/{file_id}', [AIController::class, 'deleteFile'])->name('delete');
            Route::get('/{fileId}/download', [AIController::class, 'downloadFile']);
        });
    });

});
// Route::get('/test', [AIController::class, 'test']);


// Bus view api
Route::post('/utilities',  [RouteController::class, 'busUtilitiesSearch'])->name('route.utilities');
Route::get('/search/xe-khach',  [RouteController::class, 'busListRouteSearch'])->name('bus.list.search');
Route::get('/info/xe-khach/seat-map/{tripCode}/{keyId}',  [RouteController::class, 'busSeatMap']);
Route::get('/info/xe-khach/{companyId}/{type}',  [RouteController::class, 'busInfo']);
Route::get('/info/xe-khach/cancel-policy/{tripCode}/{seatTemplateMap}',  [RouteController::class, 'busCancellationPolicy']);
Route::get('/images/xe-khach/{companyId}',  [RouteController::class, 'busImageCompany']);

// Train view api
Route::post('/info/tau-hoa/seat-map',  [RouteController::class, 'getSeatMap']);
Route::post('/discount/tau-hoa',  [BookingController::class, 'getDiscountSeat']);

// Zalo mkt api
Route::prefix('/mkt/user')->name('mkt.user.')->group(function () {
    Route::get('/register', [UserController::class, 'registerZaloMkt'])->name('register');
    Route::get('/login', [UserController::class, 'loginZaloMkt'])->name('login');
    Route::post('/change-password', [UserController::class, 'changePasswordZaloMkt'])->name('change-password');
    Route::get('/', [UserController::class, 'getZaloMkt']);

    Route::get('/check-expired', [UserController::class, 'checkDateExpired'])->name('check-expired');
});


// Admin sidebar setting API
Route::prefix('/admin')->name('theme.settings')->group(function () {
    Route::get('/theme-settings', [AdminSettingController::class, 'indexTheme'])->name('index');
    Route::put('/theme-settings', [AdminSettingController::class, 'updateTheme'])->name('update');
});


// Admin logo setting API
Route::prefix('/admin')->name('logo.settings')->group(function () {
    Route::get('/logo-settings', [AdminSettingController::class, 'indexLogo'])->name('index');
    Route::post('/logo-settings', [AdminSettingController::class, 'updateLogo'])->name('update');
});