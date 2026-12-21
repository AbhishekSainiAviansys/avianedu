<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;
Route::get('/dbcheck', function () {
    $c = config('database.connections.mysql');
    unset($c['password']);

    try {
        $server = \DB::select('select database() as db, @@socket as sock, @@datadir as dir');
    } catch (\Exception $e) {
        $server = $e->getMessage();
    }

    return [
        'default' => config('database.default'),
        'host' => $c['host'],
        'port' => $c['port'],
        'database' => $c['database'],
        'socket' => $c['unix_socket'],
        'url_set' => !empty($c['url']),
        'result' => $server,
    ];
});
Route::get('/', [PageController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    Route::post('/email/verification-notification', [VerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.resend');
});

Route::get('/study-materials', [ContentController::class, 'index'])->defaults('type', 'material')->name('content.materials');
Route::get('/mock-papers', [ContentController::class, 'index'])->defaults('type', 'mock')->name('content.mocks');
Route::get('/content/{content}', [ContentController::class, 'show'])->name('content.show');
Route::middleware('auth')->group(function () {
    Route::get('/content/{content}/preview', [ContentController::class, 'preview'])->name('content.preview');
    Route::get('/content/{content}/buy', [ContentController::class, 'buy'])->name('content.buy');
    Route::post('/content/{content}/order', [ContentController::class, 'createOrder'])->name('content.order');
    Route::post('/content/{content}/payment/verify', [ContentController::class, 'verifyPayment'])->name('content.payment.verify');
    Route::get('/content/{content}/download', [ContentController::class, 'download'])->name('content.download');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminController::class, 'loginForm'])->name('login');
        Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/home-pages', [AdminController::class, 'index'])->name('home-pages');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::post('/home-pages', [AdminController::class, 'storeHomePage'])->name('home-pages.store');
        Route::post('/home-pages/{homePage}/activate', [AdminController::class, 'activateHomePage'])->name('home-pages.activate');
        Route::get('/contents/create', [AdminController::class, 'contentForm'])->name('contents.create');
        Route::post('/contents', [AdminController::class, 'storeContent'])->name('contents.store');
        Route::get('/contents/{content}/edit', [AdminController::class, 'editContent'])->name('contents.edit');
        Route::put('/contents/{content}', [AdminController::class, 'updateContent'])->name('contents.update');
        Route::get('/contents/{content}/preview', [AdminController::class, 'contentPreview'])->name('contents.preview');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}/purchases', [AdminController::class, 'userPurchases'])->name('users.purchases');
        Route::get('/users/{user}/tracking', [AdminController::class, 'tracking'])->name('users.tracking');
        Route::get('/purchases', [AdminController::class, 'purchases'])->name('purchases');
        Route::get('/tracking', [AdminController::class, 'tracking'])->name('tracking');
        Route::post('/home-pages/{homePage}/sections', [AdminController::class, 'storeSection'])->name('home-pages.sections.store');
        Route::put('/home-sections/{section}', [AdminController::class, 'updateSection'])->name('home-sections.update');
        Route::post('/home-sections/{section}/toggle', [AdminController::class, 'toggleSection'])->name('home-sections.toggle');
        Route::post('/credentials', [AdminController::class, 'storeCredential'])->name('credentials.store');
        Route::put('/credentials/{credential}', [AdminController::class, 'updateCredential'])->name('credentials.update');

        // Settings routes
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
        Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    });
});
Route::get('/media/hero-video', [PageController::class, 'heroVideo'])->name('media.hero-video');
Route::get('/media/train-sound', [PageController::class, 'trainSound'])->name('media.train-sound');
Route::get('/media/images/{image}', [PageController::class, 'mediaImage'])->name('media.image');

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/domains', [PageController::class, 'domains'])->name('domains');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/careers', [PageController::class, 'careers'])->name('careers');
Route::get('/creators', [PageController::class, 'creators'])->name('creators');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContact'])->name('contact.send');

Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/return-policy', [PageController::class, 'returns'])->name('returns');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');
