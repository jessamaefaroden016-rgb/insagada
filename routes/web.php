<?php

use Illuminate\Support\Facades\Route;

    use App\Http\Controllers\TouristSpotController;
    use App\Http\Controllers\TourPackageController;
    use App\Http\Controllers\AccommodationController;
    use App\Http\Controllers\BookingController;
    use App\Http\Controllers\GuideController;
    use App\Http\Controllers\ItineraryController;

    Route::get('/spots', [TouristSpotController::class, 'indexPaginated']);
    Route::resource('tourist_spots',TouristSpotController::class);
    Route::resource('packages', TourPackageController::class);
    Route::resource('accommodations', AccommodationController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('guides', GuideController::class);
    Route::resource('itineraries', ItineraryController::class);

Route::get('/', function () {
    return view('welcome');
    
});
    