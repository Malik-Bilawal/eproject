<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Mail\Mailables\Content;
use App\Http\Controllers\User\AboutController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MusicController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\user\ContactController;
use App\Http\Controllers\User\DashBoardController;
use App\Http\Controllers\User\MusicPageController;

use App\Http\Controllers\user\VideoPagecontroller;
use App\Http\Controllers\Admin\Auth\LoginController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::prefix('admin')->name('admin.')->group(function () {

    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');


    Route::middleware('auth:admin')->group(function () {


      Route::get('/dashboard', [AdminController::class, 'dashboard'])->name("dashboard");
      Route::get('/admin/dashboard-counts', [DashboardController::class, 'getCounts']);

      Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');


        //MUSIC 
        Route::get('/music', [MusicController::class, 'index'])->name('music.index');
        Route::get('music/add', [MusicController::class, 'create'])->name('music.create');
        Route::post('music/store', [MusicController::class, 'store'])->name('music.store');
        Route::get('/music/{music}/edit', [MusicController::class, 'edit'])->name('music.edit');
        Route::put('/music/{music}', [MusicController::class, 'update'])->name('music.update');
        Route::delete('/music/{music}', [MusicController::class, 'destroy'])->name('music.destroy');

        //VIDEOS
        Route::get('/video', [VideoController::class, 'index'])->name('video.index');
        Route::get('/video/add', [VideoController::class, 'create'])->name('video.create');
        Route::post('/video/store', [VideoController::class, 'store'])->name('video.store');
        Route::get('/video/{video}/edit', [VideoController::class, 'edit'])->name('video.edit');
        Route::put('/video/{video}', [VideoController::class, 'update'])->name('video.update');
        Route::delete('/video/{video}', [VideoController::class, 'destroy'])->name('video.destroy');

    });


  

});


  //USER SIDE ROUTE

Route::get('/', [DashBoardController::class, 'index'])->name('home');
Route::get('/music', [MusicPageController::class, 'index'])->name('music');
Route::get('/video', [VideoPagecontroller::class, 'index'])->name('video');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('contact/send',  [ContactController::class, 'store'])->name('contact.store');
Route::get('/about', [AboutController::class, 'index'])->name('about');







    
