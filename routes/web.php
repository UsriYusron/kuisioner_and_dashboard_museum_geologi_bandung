<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\KuisionerTerimaKasihMail;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KuisionerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\KuisionerExportController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\TypeQuestion;
use App\Http\Controllers\TypeQuestionController;
use App\Models\Kota;

use App\Models\Provinsi;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// ------------------------------
// FORM KUISIONER (Publik)
// ------------------------------
Route::get('/kuisioner', [KuisionerController::class, 'create'])->name('kuisioner.form');

Route::post('/kuisioner', [KuisionerController::class, 'store'])
    ->middleware('throttle:10,1') // cegah spam: max 10 submit/menit per IP
    ->name('kuisioner.store');

// Halaman terima kasih (dua alias nama route untuk kompatibilitas)
Route::get('/terima-kasih', [KuisionerController::class, 'terimaKasih'])->name('kuisioner-terimaKasih');
Route::get('/kuisioner/terimakasih', [KuisionerController::class, 'terimaKasih'])->name('kuisioner.thanks');

// Dropdown dinamis provinsi (untuk isian provinsi di form/filters)
Route::get('/provinsi', function () {
    return response()->json(
        Provinsi::orderBy('nama')->get(['id', 'nama'])
    );
})->name('api.provinsi');

// Dropdown dinamis kota berdasarkan provinsi
Route::get('/kota/{provinsi_id}', function ($provinsi_id) {
    return response()->json(
        Kota::where('provinsi_id', $provinsi_id)->get(['id', 'nama'])
    );
})->name('api.kota');


// ------------------------------
// DASHBOARD (Login + Verified)
// ------------------------------
Route::middleware(['auth', 'verified'])->group(function () {
    // goto dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // goto data
    Route::get('/data', [DataController::class, 'data'])->name('data');
    // goto Form edit
    Route::get('/data/{id}/edit', [DataController::class, 'edit'])->name('data.edit');
    // Update data
    Route::put('/data/{id}/update', [DataController::class, 'update'])->name('data.update');
    // Hapus data
    Route::delete('/data/{id}/delete', [DataController::class, 'destroy'])->name('data.destroy');
    // export data
    Route::get('/data/export', [DataController::class, 'export'])->name('data.export');

    // goto saran
    Route::get('/saran', [DashboardController::class, 'saran'])->name('saran');

    // goto pertanyaan
    Route::get('/pertanyaan', [QuestionController::class, 'index'])->name('pertanyaan');
    // goto view pertanyaan
    Route::get('/questions', [QuestionController::class, 'create'])->name('questions.create');
    // simpan pertanyaan
    Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
    // goto view edit
    Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
    // simpan edit
    Route::post('/questions/{id}', [QuestionController::class, 'update'])->name('questions.update');
    // delete
    Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])->name('questions.destroy');
    
    // goto jenis pertanyaan
    Route::get('/jenis-pertanyaan', [TypeQuestionController::class, 'index'])->name('typeofquestions.jenis-pertanyaan');
    // simpan jenis pertanyaan
    Route::post('/tambah-jenis', [TypeQuestionController::class, 'store'])->name('jenis.store');
    // goto view jenis pertanyaan
    Route::get('/tambah-jenis', [TypeQuestionController::class, 'create'])->name('jenis.create');
    // goto view edit
    Route::get('/edit-jenis/{id}/edit', [TypeQuestionController::class, 'edit'])->name('jenis.edit');
    // simpan edit
    Route::post('/edit-jenis/{id}', [TypeQuestionController::class, 'update'])->name('jenis.update');
    // delete
    Route::delete('/jenis/{id}', [TypeQuestionController::class, 'destroy'])->name('jenis.destroy');
    
    // goto layanan
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan');
    // goto view pertanyaan
    Route::get('/service', [LayananController::class, 'create'])->name('service.create');
    // simpan layanan
    Route::post('/service', [LayananController::class, 'store'])->name('service.store');

    Route::get('api/kota-data/{provinsiId}', [DashboardController::class, 'getKotaDataByProvinsi']);

    // PROFIL USER (Default dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/chart/kota/{provinsiId}', [DashboardController::class, 'getRespondenPerKota'])
    ->name('chart.kota');

});

// ------------------------------
// Route DEV: Test kirim email (aktif hanya di local/staging atau saat debug)
// ------------------------------
if (app()->environment(['local', 'staging']) || config('app.debug')) {
    Route::get('/test-email', function () {
        Mail::to('kamu@contoh.com')->send(
            new KuisionerTerimaKasihMail(
                'Tester',
                now()->timezone('Asia/Jakarta')->format('d F Y, H:i'),
                'Ringkasan contoh'
            )
        );
        return 'Email test dikirim. Cek Mailtrap / storage/logs/laravel.log';
    })->middleware('throttle:3,1')->name('dev.test-email');

    // ------------------------------
    // DEV ONLY: One-click login (aktif di local/staging/debug)
    // ------------------------------
    if (app()->environment(['local', 'staging']) || config('app.debug')) {
        Route::get('/dev/login-as/{id?}', function ($id = null) {
            $user = $id ? \App\Models\User::findOrFail($id) : \App\Models\User::firstOrFail();
            Auth::login($user);
            return redirect()->route('dashboard');
        })->middleware('throttle:5,1')->name('dev.login-as');
    }
}

// Autentikasi (register, login, reset password, dll)
require __DIR__ . '/auth.php';
