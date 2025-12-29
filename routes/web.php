<?php

// use App\Http\Controllers\anjay;
use App\Http\Controllers\calcu;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HelloController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('index');
});
Route::get('/c', [HelloController::class, 'index'])->name('cikal');
Route::get('/p', [HomeController::class, 'index'])->name('home');
Route::get('/showRoom', [HomeController::class, 'showRoom'])->name('showRoom');
// Route::resource('/product',ProductController::class )->only(['index', 'show']);


// Route::apiResources([
//     '/product' => ProductController::class,
//     '/car' => CarController::class,
// ]);

// Route::get('/sum/{a}/{b}', [calcu::class, 'sum'])->whereNumber(['a','b']);
// Route::get('/sub/{a}/{b}', [calcu::class, 'sub'])->whereNumber(['a','b']);
// Route::get('/mul/{a}/{b}', calcu::class);

// Route::get('/p', function () {

// $anj = route('kanjut');
    
//     return view('welcome');
// });

// Route::get('/cal/{num}/{num2}', function(int $num, int $num2){
//     $sum = $num + $num2;
//     return "Hasil dari $num + $num2 = $sum";

// });



// Route::get('nama/{id}', function(string $id){
//     return "Halo, id saya $id";
// })->whereNumber('id');
// Route::get('nama/{nama}', function(string $nama){
//     return "Halo, nama saya $nama";
// });
// Route::get('/car/invok', CarController::class);

// Route::controller(CarController::class)->group(function(){
// Route::get( '/car/dua', 'second');
// Route::get('/car', 'index');
// Route::get('/product','__invoke');
// });

// Route::get('/car/dua', [CarController::class, 'second']);
// Route::get('/car', [CarController::class, 'index']);


// Route::get('/kanjut', action: function(){
//     return "Ini adalah route kanjut";
// })->name('kanjut');


// Route::prefix('admin')->group(function(){
//     Route::get('/dashboard', function(){
//         return "Ini adalah halaman dashboard admin";
//     });
//     Route::get('/settings', function(){
//         return "Ini adalah halaman settings admin";
//     });
// });