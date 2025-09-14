<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::middleware('auth')->group(function () {
//     Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
//     Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
// });

use App\Events\MessageSent;

Route::get('/test-broadcast', function () {
    broadcast(new MessageSent("Hello from Laravel + Pusher!"));
    return "Broadcast event has been sent!";
});
