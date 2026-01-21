<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\ZohoAuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ViewController;


use App\Http\Controllers\CarController;
Route::get('/', function () {

    return view('welcome');
});

// Route::get('/sample', function () {
//     return view('sampleview', ['name' => 'ziegen']);
// });

Route::get('/auth/zoho', [ZohoAuthController::class, 'redirect']);
Route::get('/auth/zoho/callback', [ZohoAuthController::class, 'callback']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Route::view('/test','testview');

// Route::get('users/{id}', function ($id) {
//     return "User ID: " . $id;

// });

// //optional parameter
// Route::get('posts/{postId?}', function ($postId = null) {
//     if ($postId) {
//         return "Post ID: " . $postId;
//     } else {
//         return "No Post ID provided.";
//     }
// });

// //route validation
// Route::get('products/{productId}', function ($productId) {
//     return "Product ID: " . $productId;
// })->where('productId', '[0-9]+');

// Route::get('phones/{phoneNumber}', function ($phoneNumber) {
//     return "Phone Number: " . $phoneNumber;
// })->where('phoneNumber', '[0-9]{3}-[0-9]{3}-[0-9]{4}');

// //named route
// Route::get('profile/{username}', function ($username) {
//     return "Profile of " . $username;
//     dump(route('profile.show', ['username' => $username]));
// })->name('profile.show');

// //fallback route
// Route::fallback(function () {
//     return "The page you are looking for does not exist. Please check the URL or return to the homepage.";
// });

// //route with name and sum for params
// Route::get('calculate/{num1}/{num2}', function ($num1, $num2) {
//     $sum = $num1 + $num2;
//     return "The sum of {$num1} and {$num2} is {$sum}.";
// })->name('calculate.sum');

// Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
// Route::controller(DashboardController::class)->group function () {
//     Route::get('/dashboard', 'index')->name('dashboard')->middleware('auth');
// };

// Route::get('/', [ViewController::class, 'home'])->name('home');


// Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
// Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
// Route::get('/cars/{car}/edit', [CarController::class, 'edit'])->name('cars.edit');
// Route::put('/cars/{car}', [CarController::class, 'update'])->name('cars.update');
// Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');


// Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
// Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
// Route::post('/services', [CarController::class, 'addService'])->name('services.store');
// Route::delete('/cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
