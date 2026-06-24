<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\BerkasController;

use App\Models\Santri;
use App\Models\Berkas;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $totalSantri = Santri::count();

        $totalOCR = Berkas::count();

        $avgAccuracy = Berkas::whereNotNull('accuracy')
            ->avg('accuracy');

        $avgCer = Berkas::whereNotNull('cer')
            ->avg('cer');

        return view('dashboard', [
            'totalSantri' => $totalSantri,
            'totalOCR' => $totalOCR,
            'accuracy' => round($avgAccuracy ?? 0, 2),
            'cer' => round($avgCer ?? 0, 4),
        ]);

    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | SANTRI
    |--------------------------------------------------------------------------
    */

    Route::resource('santri', SantriController::class);

    /*
    |--------------------------------------------------------------------------
    | BERKAS OCR
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/berkas',
        [BerkasController::class, 'index']
    )->name('berkas.index');

    Route::get(
        '/berkas/create',
        [BerkasController::class, 'create']
    )->name('berkas.create');

    Route::post(
        '/berkas',
        [BerkasController::class, 'store']
    )->name('berkas.store');

    Route::delete(
        '/berkas/{berka}',
        [BerkasController::class, 'destroy']
    )->name('berkas.destroy');

    /*
    |--------------------------------------------------------------------------
    | GROUND TRUTH + CER + ACCURACY
    |--------------------------------------------------------------------------
    */

    Route::post(
        '/berkas/{id}/ground-truth',
        [BerkasController::class, 'saveGroundTruth']
    )->name('berkas.groundtruth');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - LAPORAN OCR
    |--------------------------------------------------------------------------
    */

    Route::get('/laporan-ocr', function () {

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $berkas = Berkas::with('santri')
            ->latest()
            ->get();

        return view(
            'admin.laporan-ocr',
            compact('berkas')
        );

    })->name('laporan.ocr');

    /*
    |--------------------------------------------------------------------------
    | ADMIN - ANALISIS OCR
    |--------------------------------------------------------------------------
    */

    Route::get('/analisis-ocr', function () {

        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $berkas = Berkas::with('santri')
            ->latest()
            ->get();

        return view(
            'admin.analisis-ocr',
            compact('berkas')
        );

    })->name('analisis.ocr');

});