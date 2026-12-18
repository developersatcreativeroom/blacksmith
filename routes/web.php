<?php

use App\Http\Controllers\Frontend\AuthController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\CareerController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CatalogueController;
use App\Http\Controllers\Frontend\CatalogueLibraryController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\EventController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\Frontend\SitemapController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home',function(){
    return view('frontend.home.home');
});

// ===========================================================BACKEND ROUTES===============================================================
Route::prefix('admin')->name('admin.')->group(function () {
    require base_path('./routes/admin.php');
});


// ===========================================================FRONTEND ROUTES==============================================================

// Home routes
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/about', [HomeController::class, 'about'])->name('about.index');
Route::get('/capabilities', [HomeController::class, 'capabilities'])->name('capabilities.index');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact.index');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.index');
Route::get('/videos', [HomeController::class, 'videos'])->name('videos.index');



// Blog routes 
Route::prefix('blogs')->name('blogs.')->controller(BlogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/details/{uuid}', 'details')->name('details');
});


// Blog routes 
Route::prefix('events')->name('events.')->controller(EventController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/details/{uuid}', 'details')->name('details');
});


// Career routes 
Route::prefix('careers')->name('careers.')->controller(CareerController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/submit', 'submit')->name('submit');
});

// Enquiry routes 
Route::prefix('enquiries')->name('enquiries.')->controller(EnquiryController::class)->group(function () {
    Route::get('/{uuid?}', 'index')->name('index');
    Route::post('/submit', 'submit')->name('submit');
});



// Product routes 
Route::prefix('products')->name('products.')->controller(ProductController::class)->group(function () {
    Route::get('/{category_uuid?}', 'index')->name('index');
    Route::post('/filter/{category_uuid?}', 'filter')->name('filter');
    Route::get('/{category}/{uuid}', 'details')->name('details');
    Route::get('/categories/{uuid}', 'productByCategories')->name('categories');
});

// Cart routes 
Route::prefix('checkout')->name('cart.')->controller(CartController::class)->group(function () {
    Route::get('/{uuid?}', 'index')->name('index');
     Route::post('/quantity/update', 'quantityupdate')->name('quantity.update');
    Route::get('/destroy/{id}', 'destroy')->name('destroy');
    Route::post('/cart/submit','cartsubmit')->name('submit');
    Route::get('/thank-you/{uuid}', 'thankyou')->name('thankyou');
});


// Address routes 
Route::prefix('addresses')->name('addresses.')->controller(CartController::class)->group(function () {
    Route::post('/manage','saveorupdate')->name('saveorupdate');
    Route::post('/set-default','setdefault')->name('set-default');
});





// Catalogue Routes
Route::prefix('catalogues')->name('catalogues.')->controller(CatalogueController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/view', 'view')->name('view');
    Route::get('/download', 'download')->name('download');
});

// Catalogue Library Routes
Route::prefix('catalogue-library')->name('catalogue-library.')->controller(CatalogueLibraryController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{uuid}/view', 'view')->name('view');
    Route::get('/{uuid}/file', 'file')->name('file');
    Route::get('/{uuid}/download-direct', 'directDownload')->name('download-direct');
    Route::post('/{uuid}/download', 'download')->name('download');
});


// Catalogue Routes
Route::prefix('auth')->name('auth.')->controller(AuthController::class)->group(function () {
    Route::get('/register', 'register')->name('register.index');
    Route::post('/register/submit', 'registersubmit')->name('register.submit');
    Route::get('/login', 'login')->name('login.index');
    Route::post('/login/submit', 'loginsubmit')->name('login.submit');
    Route::post('/logout', 'logout')->name('logout');
});

Route::post('/products/enquiries',[EnquiryController::class,'productenquiries'])->name('products.enquiries.submit');

// Sitemap routes
Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap.xml');







Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
