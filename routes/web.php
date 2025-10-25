<?php

use App\Http\Controllers\Blade\PromotionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();
Route::group(['middleware'=>"auth"],function (){
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::resource('users', App\Http\Controllers\Blade\UserController::class);
    Route::resource('roles', App\Http\Controllers\Blade\RolesController::class);
    Route::get('permissions', [App\Http\Controllers\Blade\PermissionsController::class,'index'])->name('permissions.index');

    Route::resource('promotions', PromotionController::class);
    Route::get('/promotion/import', [PromotionController::class, 'importForm'])->name('promotions.import.form');
    Route::post('/promotion/import', [PromotionController::class, 'import'])->name('promotions.import');
    Route::get('/promotion/template', [PromotionController::class, 'downloadTemplate'])->name('promotions.template');
});
