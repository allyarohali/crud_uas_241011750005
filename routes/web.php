<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JadwalPertandinganController;
use App\Models\JadwalPertandingan;
use Carbon\Carbon;

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/detail/{id}', [HomeController::class, 'detail'])
    ->name('detail');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {

        $totalJadwal = JadwalPertandingan::count();

        $totalCabang = JadwalPertandingan::distinct('cabang_olahraga')->count();

        $jadwalTerbaru = JadwalPertandingan::latest()->take(5)->get();

        $eventTerdekat = JadwalPertandingan::whereDate('tanggal', '>=', Carbon::today())
            ->orderBy('tanggal', 'asc')
            ->first();

        return view('admin.dashboard', compact(
            'totalJadwal',
            'totalCabang',
            'jadwalTerbaru',
            'eventTerdekat'
        ));

    })->name('dashboard');

    Route::resource('jadwal', JadwalPertandinganController::class);

});