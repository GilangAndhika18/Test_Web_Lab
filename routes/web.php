<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\GuestMemberController;
use App\Http\Controllers\GuestPublicationController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [ActivityPublicController::class, 'home']);

Route::get('/member', [GuestMemberController::class, 'index'])->name('member');
Route::get('/publikasi', [GuestPublicationController::class, 'index'])->name('publikasi');
Route::get('/profileLab', function () {
    return view('profileLab');
});
Route::get('/kegiatan', [ActivityPublicController::class, 'index'])->name('activities.index');
Route::get('/kegiatan/{activity}', [ActivityPublicController::class, 'show'])->name('activities.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Route Resource untuk Member (otomatis meng-cover 7 route CRUD standar)
    Route::resource('members', MemberController::class);

});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('members', MemberController::class);
    Route::resource('publications', PublicationController::class); // <-- Tambahkan ini
});

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('activities', ActivityController::class);
});


require __DIR__.'/auth.php';