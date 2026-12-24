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
        Route::get('/footer', [AdminController::class, 'footerSettings'])->name('footer');
        Route::put('/footer', [AdminController::class, 'updateFooter'])->name('footer.update');

        // New sidebar menu routes
        Route::get('/about-us', [AdminController::class, 'aboutUs'])->name('about-us');
        Route::get('/services', [AdminController::class, 'services'])->name('services');
        Route::get('/contact-us', [AdminController::class, 'contactUs'])->name('contact-us');
        Route::get('/what-we-make', [AdminController::class, 'whatWeMake'])->name('what-we-make');
        Route::get('/study-material-workbooks', [AdminController::class, 'studyMaterialWorkbooks'])->name('study-material-workbooks');
        Route::get('/mock-papers-test-series', [AdminController::class, 'mockPapersTestSeries'])->name('mock-papers-test-series');
        Route::get('/content-licensing', [AdminController::class, 'contentLicensing'])->name('content-licensing');
        Route::get('/assessment-consulting', [AdminController::class, 'assessmentConsulting'])->name('assessment-consulting');
        Route::get('/terms-conditions', [AdminController::class, 'termsConditions'])->name('terms-conditions');
        Route::get('/privacy-policy', [AdminController::class, 'privacyPolicy'])->name('privacy-policy');
        Route::get('/return-policy', [AdminController::class, 'returnPolicy'])->name('return-policy');
        Route::put('/about-us', [AdminController::class, 'updateAboutUs'])->name('update-about-us');
        Route::put('/services', [AdminController::class, 'updateServices'])->name('update-services');
        Route::put('/contact-us', [AdminController::class, 'updateContactUs'])->name('update-contact-us');
        Route::put('/what-we-make', [AdminController::class, 'updateWhatWeMake'])->name('update-what-we-make');
        Route::put('/study-material-workbooks', [AdminController::class, 'updateStudyMaterialWorkbooks'])->name('update-study-material-workbooks');
        Route::put('/mock-papers-test-series', [AdminController::class, 'updateMockPapersTestSeries'])->name('update-mock-papers-test-series');
        Route::put('/content-licensing', [AdminController::class, 'updateContentLicensing'])->name('update-content-licensing');
        Route::put('/assessment-consulting', [AdminController::class, 'updateAssessmentConsulting'])->name('update-assessment-consulting');
        Route::put('/terms-conditions', [AdminController::class, 'updateTermsConditions'])->name('update-terms-conditions');
        Route::put('/privacy-policy', [AdminController::class, 'updatePrivacyPolicy'])->name('update-privacy-policy');
        Route::put('/return-policy', [AdminController::class, 'updateReturnPolicy'])->name('update-return-policy');

        // Contact page routes
        Route::get('/contact-page', [AdminController::class, 'contactPage'])->name('contact-page');
        Route::put('/contact-page', [AdminController::class, 'updateContactPage'])->name('contact-page.update');

        // Enquiries route
        Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('enquiries');
        Route::put('/enquiries/{enquiry}/close', [AdminController::class, 'closeEnquiry'])->name('enquiries.close');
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
