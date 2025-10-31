<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\PendaftarRPLController;
use App\Http\Controllers\Upload\UploadBerkasController;
use App\Http\Controllers\Upload\LaporanPendaftarRPLController;
use App\Http\Controllers\Jalurrpl\JalurRPLController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\sertifikatrpl\SertifikatRPLController; 
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

//HOME
Route::get('/home', 'HomeController@index')->name('home');

//BYPASS LOGIN
Route::get('/Bypassmitra/loginDenganMitraDariPMB/{username}', [LoginController::class, 'loginDenganMitraDariPMB'])->name('bypassmitra.login');

// ROLE
Route::middleware(['auth'])->group(function () {
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
});
// DAFTAR USERS EDIT, DEL, LOGIN AS
Route::middleware(['auth'])->group(function () {
    Route::get('/dfusers', [UsersController::class, 'index'])->name('dfusers.index');
    Route::get('/users/{id}/edit', [ProfileController::class, 'editByAdmin'])->name('users.edit');
    Route::put('/users/{id}', [ProfileController::class, 'updateByAdmin'])->name('users.update');
    Route::get('/users/{id}/login-as', [UsersController::class, 'loginAs'])->name('users.login_as');
    Route::delete('/users/{id}', [UsersController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{id}/berkas-count', [UsersController::class, 'getBerkasCount']);
    
    // SINKRONISASI SIAKAD USER - Hanya untuk Admin (Role 1)
    // Validasi role dilakukan di controller level
    Route::get('/users/sync-siakad', [ProfileController::class, 'syncSiakadForm'])->name('users.sync-siakad');
    Route::post('/users/sync-siakad', [ProfileController::class, 'syncSiakadStore'])->name('users.sync-siakad.store');
    Route::get('/api/siakad/search-users', [ProfileController::class, 'searchSiakadUsers'])->name('api.siakad.search-users');
});

//PROFILE
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// DAFTAR PENDAFTAR RPL
Route::middleware(['auth'])->group(function () {
    Route::get('/pendaftar-rpl', [PendaftarRPLController::class, 'index'])->name('pendaftar.index');
    // Pindahkan get-documents sebelum route dengan parameter id untuk menghindari konflik
    Route::get('/pendaftar-rpl/get-documents/{id}', [PendaftarRPLController::class, 'getDocuments'])->name('pendaftar.documents');
    Route::put('/pendaftar-rpl/{id}', [PendaftarRPLController::class, 'update'])->name('pendaftar.update');
    Route::get('/pendaftar-rpl/{id}/print', [PendaftarRPLController::class, 'print'])->name('pendaftar.print');
    Route::delete('/pendaftar-rpl/{id}', [PendaftarRPLController::class, 'destroy'])->name('pendaftar.destroy');
    
    // Berkas routes
    Route::prefix('berkas')->group(function () {
        Route::post('/update-status/{id}', [UploadBerkasController::class, 'updateStatus'])->name('berkas.updateStatus');
        Route::get('/view/{id}', [UploadBerkasController::class, 'viewDocument'])->name('berkas.view');
    });
});

// UPLOAD 3 FILES 
Route::middleware(['auth', 'throttle:10,1'])->group(function () {
    // Routes untuk upload berkas
    Route::get('/berkas/upload/{kode_file}', [UploadBerkasController::class, 'index'])
         ->name('berkas.upload');
    Route::post('/berkas/store', [UploadBerkasController::class, 'store'])
         ->name('berkas.store')
         ->middleware('web');
});

//DOWNLOAD
Route::middleware(['auth'])->group(function () {
    Route::get('/berkas/download/{id}', [UploadBerkasController::class, 'download'])
         ->name('berkas.download');
});

// LAPORAN PENDAFTAR RPL
Route::middleware(['auth'])->group(function () {
    Route::get('/laporan-pendaftar-rpl', [LaporanPendaftarRPLController::class, 'index'])->name('laporan.pendaftar.index');
    Route::get('/laporan-pendaftar-rpl', [LaporanPendaftarRPLController::class, 'index'])->name('laporan.pendaftar.index');
    Route::get('/laporan-pendaftar-rpl/export', [LaporanPendaftarRPLController::class, 'export'])->name('laporan.pendaftar.export');
});

//JALUR RPL VIEW
Route::middleware(['auth'])->group(function () {
    Route::get('/jalur-rpl', [JalurRPLController::class, 'index'])->name('jalur.index');
});

//SERTIFIKAT PELAKSANAAN RPL
Route::middleware(['auth'])->group(function () {
    Route::get('/sertifikat-rpl', [SertifikatRPLController::class, 'index'])->name('sertifikat.index');
});

// Pindahkan logika ke controller untuk lebih aman
Route::middleware(['auth'])->group(function () {
    Route::get('document/{encrypted}', [PDFController::class, 'view'])->name('view.pdf');
    Route::get('download/{encrypted}', [PDFController::class, 'download'])->name('download.pdf');
});

Route::get('/about', function () {
    return view('about');
})->name('about');
