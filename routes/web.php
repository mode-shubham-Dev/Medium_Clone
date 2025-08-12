<?php

use App\Http\Controllers\ClapController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\FollowerController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log; 

Route::get('/', function () {
    return view('welcome');
});

Route::get('/@{user:username}', [PublicProfileController::class, 'show'])
    ->name('profile.show');

Route::get('/', [PostController::class, 'index'])
        ->name('dashboard');
        
 Route::get('/@{username}/{post:slug}', [PostController::class, 'show'])
        ->name('post.show');

Route::middleware(['auth', 'verified'])->group(function(){   

    Route::get('/category/{category}', [PostController::class, 'category'])
        ->name('post.byCategory');

    Route::get('/post/create', [PostController::class, 'create'])
        ->name('post.create');

    Route::post('/post/create', [PostController::class, 'store'])
        ->name('post.store');

    Route::post('/follow/{user:username}', [FollowerController::class, 'followUnfollow'])
        ->name('follow');

     Route::post('/clap/{post}', [ClapController::class, 'clap'])
        ->name('clap');

    

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Log Test Route - Add this safely at the bottom
Route::get('/log-test', function () {
    Log::error('Test error from /log-test route');
    return 'Log has been written to storage/logs/laravel.log';
});

require __DIR__.'/auth.php';
