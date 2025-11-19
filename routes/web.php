<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
    
});
    use App\Http\Controllers\TouristSpotController;
    use App\Http\Controllers\TourPackageController;
    use App\Http\Controllers\AccommodationController;
    use App\Http\Controllers\BookingController;
    use App\Http\Controllers\GuideController;
    use App\Http\Controllers\ItineraryController;

    Route::resource('spots', TouristSpotController::class);
    Route::resource('packages', TourPackageController::class);
    Route::resource('accommodations', AccommodationController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('guides', GuideController::class);
    Route::resource('itineraries', ItineraryController::class);