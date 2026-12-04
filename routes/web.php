<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Payment;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('payments',Payment::class);

Route::patch('/payments/{payment}/verify', [Payment::class, 'verify'])->name('payments.verify');
Route::patch('/payments/{payment}/reject',[Payment::class, 'reject'])->name('payments.reject');

