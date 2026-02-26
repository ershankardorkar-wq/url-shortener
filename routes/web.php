<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\DashboardController;
Route::get('/', function () {
    return view('auth.login');
});
Route::get('/s/{code}', [ShortUrlController::class, 'resolve']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::get('/accept/{token}', [InvitationController::class, 'accept']);
Route::post('/accept/{token}', [InvitationController::class, 'process']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



Route::middleware('auth')->group(function(){
 
     Route::get('/invite', [InvitationController::class, 'create'])->name('invite');
     Route::post('/invite', [InvitationController::class, 'store']);


    Route::get('/short-urls',[ShortUrlController::class,'index'])->name('short-urls');;
    Route::post('/short-urls',[ShortUrlController::class,'store']);

});



require __DIR__.'/auth.php';
