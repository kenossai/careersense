<?php

use App\Http\Controllers\BMConnect\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Black Men Connect Routes
|--------------------------------------------------------------------------
|
| Loaded from routes/web.php inside the "bmconnect." name group, either on
| the configured BMConnect domain or under the "/bmconnect" prefix.
|
*/

Route::view('/', 'bmconnect.home')->name('home');
Route::view('/about', 'bmconnect.about')->name('about');
Route::view('/community', 'bmconnect.community')->name('community');
Route::view('/programs', 'bmconnect.programs')->name('programs');
Route::view('/opportunity-exchange', 'bmconnect.opportunity-exchange')->name('opportunity-exchange');
Route::view('/impact', 'bmconnect.impact')->name('impact');
Route::view('/stories', 'bmconnect.stories')->name('stories');
Route::view('/get-involved', 'bmconnect.get-involved')->name('get-involved');
Route::view('/resources', 'bmconnect.resources')->name('resources');
Route::view('/team', 'bmconnect.team')->name('team');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
