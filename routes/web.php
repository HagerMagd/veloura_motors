<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\BookingRequestController;
use App\Http\Controllers\ProfileController;

// Dashboard Controllers
use App\Http\Controllers\Dashboard\AdvantageController;
use App\Http\Controllers\Dashboard\BookingRequestsController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\CarController as DashboardCarController;
use App\Http\Controllers\Dashboard\CarImageController;
use App\Http\Controllers\Dashboard\ContactController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\FeaturesController;
use App\Http\Controllers\Dashboard\HeroSectionController;
use App\Http\Controllers\Dashboard\NotificationsController;
use App\Http\Controllers\Dashboard\SellRequestController as DashboardSellRequestController;
use App\Http\Controllers\Dashboard\TestimonialsController;
use App\Http\Controllers\Dashboard\UsersController;
use App\Http\Controllers\Frontend\BookingRequestController as FrontendBookingRequestController;
// Frontend Controllers
use App\Http\Controllers\frontend\CarController;
use App\Http\Controllers\frontend\ContactUsController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\SellRequestController;
use App\Http\Controllers\Frontend\TestimonialController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use Illuminate\Support\Facades\Route;





/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/cars', [CarController::class, 'index'])
    ->name('cars.index');

Route::get('/featuredCars', [CarController::class, 'featuredCars'])
    ->name('featuredCars');

Route::get('/latestcar', [CarController::class, 'latestcar'])
    ->name('latestcar');

Route::get('/brands/{id}', [CarController::class, 'showBrandCars'])
    ->name('show.brand');

Route::get('/cardateils/{id}', [CarController::class, 'showcardatails'])
    ->name('showcardatails');

Route::get('/booking-Request/{id}', [CarController::class, 'BookingRequest'])
    ->name('booking.request.form');

Route::get('/RequestCarForm', [CarController::class, 'SellRequestForm'])
    ->name('sellform');
Route::post('/booking-request/{id}', [FrontendBookingRequestController::class, 'store'])
    ->middleware('auth')
    ->name('booking.request');


/*
|--------------------------------------------------------------------------
| Sell Request
|--------------------------------------------------------------------------
*/

Route::get('/sellrequestcar', [SellRequestController::class, 'index'])
    ->name('sell.request.form');

Route::post('/sellrequestcar-store', [SellRequestController::class, 'store'])
    ->name('sell.request.store');


/*
|--------------------------------------------------------------------------
| Testimonial
|--------------------------------------------------------------------------
*/

Route::get('/testimonial', [TestimonialController::class, 'index'])
    ->name('testimonial');


/*
|--------------------------------------------------------------------------
| Contact Us
|--------------------------------------------------------------------------
*/

Route::get('/contact-us', [ContactUsController::class, 'index'])
    ->name('contact.us');

Route::post('/store', [ContactUsController::class, 'store'])
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:admin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('home');


        // Cars
        Route::resource('/cars', DashboardCarController::class);

        Route::delete(
            'car-images/{image}',
            [CarImageController::class, 'destroy']
        )->name('car.images.destroy');


        // Brands
        Route::resource(
            '/car/brand',
            BrandController::class
        );


        // Testimonials
        Route::resource(
            '/testimonial',
            TestimonialsController::class
        );


        // Hero Section
        Route::resource(
            '/hero-section',
            HeroSectionController::class
        );


        // Features
        Route::resource(
            '/Features-section',
            FeaturesController::class
        );


        // Advantages
        Route::resource(
            '/advantage-section',
            AdvantageController::class
        );


        // Contact
        Route::resource(
            'contact',
            ContactController::class
        );

        // change message status
        Route::patch('/contact-read/{id}',[ContactController::class,'markAsRead'])->name('contact.read');

        //get  notifications
        Route::get('/notifications', [NotificationsController::class, 'index'])
            ->name('notifications.index');
        //make notification read
        Route::patch('notification/{id}/read',[NotificationsController::class,'markRead'])->name('notifiaction.read');


        //sell-requests
        Route::resource(
            'sell-requests',
            DashboardSellRequestController::class
        );
        Route::patch(
            'sell-requests/{sell_request}/status',
            [DashboardSellRequestController::class, 'updateStatus']
        )->name('sell.status');


        //booking request
        Route::resource(
            'booking-requests',
            BookingRequestsController::class
        );

        //booking-Showcar
        Route::get(
            'bookong-requests/{id}',
            [BookingRequestsController::class, 'Showcar']
        )->name('booking.show.car');

        //appeove car 
        Route::get(
            'booking/approvecar/{id}',
            [BookingRequestsController::class, 'approve']
        )->name('booking.approve.car');
        //Reject car 
        Route::get(
            'booking/Rejectcar/{id}',
            [BookingRequestsController::class, 'Reject']
        )->name('booking.Reject.car');

        //users 
        Route::resource(
            'users',
            UsersController::class
        );
        //changeStatus user

        Route::patch('change/Status/{id}', [UsersController::class, 'changeStatus'])->name('user.echange.Status');
    });


Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard.user.home');
Route::get('/user/dashboard/booking', [UserDashboardController::class, 'booking'])
    ->middleware('auth')
    ->name('dashboard.user.booking');
Route::get('/user/dashboard/sell', [UserDashboardController::class, 'sellRequest'])
    ->middleware('auth')
    ->name('dashboard.user.sell');
Route::get('/user/dashboard/sell-carDetails/{id}', [UserDashboardController::class, 'carDetails'])
    ->middleware('auth')
    ->name('dashboard.user.sell.cardetails');
//Delete
Route::delete('/user/dashboard/sell-Delete/{id}', [UserDashboardController::class, 'Delete'])
    ->middleware('auth')
    ->name('dashboard.user.sell.Delete');
Route::get('/user/dashboard/sell-edit/{id}', [UserDashboardController::class, 'edit'])
    ->middleware('auth')
    ->name('dashboard.user.sell.edit');

//updata
Route::put('/user/dashboard/sell-updata/{id}', [UserDashboardController::class, 'updata'])
    ->middleware('auth')
    ->name('dashboard.user.sell.updata');

//user profile
Route::resource('user/profile', UserProfileController::class);


//Admin Auth
Route::controller(AdminAuthController::class)->prefix('admin')->name('admin.login.')->group(function () {
    Route::get('/login', 'loginForm')->name('form');
    Route::post('login', 'submit')->name('submit');
});


/*
|--------------------------------------------------------------------------
| Breeze Authentication
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


require __DIR__ . '/auth.php';
