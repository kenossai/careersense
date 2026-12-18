<?php

use App\Http\Controllers\CareerSense\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Career Sense Routes
|--------------------------------------------------------------------------
|
| Loaded from routes/web.php inside the "careersense." name group, either on
| the configured Career Sense domain or under the "/careersense" prefix.
|
*/

Route::view('/', 'careersense.home')->name('home');
Route::view('/about', 'careersense.about')->name('about');
Route::view('/what-we-do', 'careersense.what-we-do')->name('what-we-do');
Route::view('/programs', 'careersense.programs')->name('programs');
Route::view('/impact', 'careersense.impact')->name('impact');
Route::view('/leadership', 'careersense.leadership')->name('leadership');
Route::view('/get-involved', 'careersense.get-involved')->name('get-involved');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
