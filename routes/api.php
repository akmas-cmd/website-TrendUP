<?php

use App\Http\Controllers\Api\MidtransCallbackController;
use App\Http\Controllers\Api\SiswaController;
use Illuminate\Support\Facades\Route;

Route::apiResource('siswa', SiswaController::class);

/*
|--------------------------------------------------------------------------
| Webhook / Notification Callback Midtrans
|--------------------------------------------------------------------------
| Menerima notifikasi otomatis dari server Midtrans ketika status
| transaksi berubah (settlement, pending, expire, cancel, dll).
*/
Route::post('/midtrans/callback', [MidtransCallbackController::class, 'handle'])->name('midtrans.callback');
