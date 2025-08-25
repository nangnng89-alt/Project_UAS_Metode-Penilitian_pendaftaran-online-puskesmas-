<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function() {
    return redirect()->route('home');
});

//route auth & register
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function() {
    Route::get('/home',[AuthController::class,'home'])->name('home');
    Route::get('profile',[AuthController::class,'editProfile'])->name('profile.edit');
    Route::put('profile',[AuthController::class,'updateProfile'])->name('profile.update');
    
    Route::get('pendaftaran',[PendaftaranController::class,'index'])->name('pendaftaran.index');
    Route::get('pendaftaran/create',[PendaftaranController::class,'create'])->name('pendaftaran.create');
    Route::post('pendaftaran',[PendaftaranController::class,'store'])->name('pendaftaran.store');
    Route::get('pendaftaran/{id}/edit',[PendaftaranController::class,'edit'])->name('pendaftaran.edit');
    Route::put('pendaftaran/{id}',[PendaftaranController::class,'update'])->name('pendaftaran.update');
    Route::delete('pendaftaran/{id}',[PendaftaranController::class,'destroy'])->name('pendaftaran.destroy');
});



//logout
    Route::post('logout', function(){
    Auth::logout();
    return redirect()->route('login');
})->name('logout');



