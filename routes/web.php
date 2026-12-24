
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LdController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\ContactController;

Route::get('/', [LdController::class, 'index'])->name('home');

// Permanent redirect for old CVD/HPHT URL
Route::permanentRedirect(
    '/cvd-hpht-diamond-detection-machine',
    '/elite'
);

Route::view('/about', 'about');
Route::view('/elite', 'elite');
Route::view('/lite', 'lite');
Route::view('/nano', 'nano');

Route::view('/software-development', 'software-development');
Route::view('/machine-learning', 'machine-learning');
Route::view('/data-engineering', 'data-engineering');

Route::view('/3d-printing', '3d-printing');
Route::view('/cad-design', 'cad-design');
Route::view('/r&d-services', 'r&d-services');

// Product link: Home page ke Our Products section par le jao
Route::get('/product', function () {
    return redirect('/#our-products');
});

Route::post('/chatbot/message', [ChatbotController::class, 'chat']);
Route::post('/contact-submit', [ContactController::class, 'submit'])
    ->name('contact.submit');
