<?php

use App\Http\Controllers\Admin\Authcontroller;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SitemapController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Redirect Routes
Route::get('/', function () {
    return redirect('/admin/dashboard');
});


// Guest Routes
Route::middleware('admin.guest')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'index')->name('login.index');
    Route::get('/forgot', 'forgot')->name('forgot.index');
    Route::post('/login/submit/{guard}', 'submit')->name('login.submit')->where('guard', 'admin|web');
    Route::post('/forgot/submit', 'forgotsubmit')->name('forgot.submit');
    Route::get('/reset-password/{token}', 'resetpassword')->name('password.reset');
    Route::post('/reset-password', 'resetpasswordsubmit')->name('password.update');
});

// Authenticated Routes
Route::middleware('admin.auth')->group(function () {

    // Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');


    // User Routes
    Route::prefix('users')->controller(UserController::class)->name('users.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/details/{uuid}', 'details')->name('details');
        Route::get('/profile/{uuid}', 'details')->name('profile');
        Route::post('/profile/{uuid}/change-password', 'changePassword')->name('profile.changepassword');
        Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');
        Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');
        Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');
        Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');
    });

    // Blog Routes
    Route::prefix('blogs')->name('blogs.')->group(function () {

        Route::controller(BlogController::class)->name('')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');
            Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');
            Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');
            Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');
        });

        // Category Routes
        Route::prefix('categories')->controller(CategoryController::class)->name('categories.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');
            Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');
            Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');
            Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');
        });
    });


    // Blog Routes
    Route::prefix('events')->name('events.')->group(function () {

        Route::controller(EventController::class)->name('')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');
            Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');
            Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');
            Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');
        });

       
    });

    // Product Routes
Route::prefix('products')->name('products.')->group(function () {

    Route::controller(ProductController::class)->name('')->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');

        Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');

        Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');

        Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');

    });

    // Category Routes
    Route::prefix('categories')
        ->controller(ProductCategoryController::class)
        ->name('categories.')
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/createoredit/{uuid?}', 'createoredit')->name('createoredit');

            Route::post('/saveorupdate/{uuid?}', 'saveorupdate')->name('saveorupdate');

            Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');

            Route::post('/togglestatus/{uuid}', 'togglestatus')->name('togglestatus');

        });

});






     // Enquiry Routes
    Route::prefix('enquiries')->controller(EnquiryController::class)->name('enquiries.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{uuid?}', 'details')->name('details');
        Route::delete('/destroy/{uuid}', 'destroy')->name('destroy');
    });

    // Sitemap Routes
    Route::prefix('sitemap')->controller(SitemapController::class)->name('sitemap.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/generate', 'generate')->name('generate');
    });

    // Maintenance Routes
    Route::prefix('maintenance')->controller(MaintenanceController::class)->name('maintenance.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/storage-link', 'storageLink')->name('storage-link');
        Route::post('/clear-cache', 'clearCache')->name('clear-cache');
    });






    // Logout Routes
    Route::post('/logout/{guard}', [AuthController::class, 'logout'])->name('logout')->where('guard', 'admin|web');
});
