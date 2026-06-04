<?php

use App\Http\Controllers\BagianController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SuratLaporanDinasController;
use App\Http\Controllers\SuratPerintahTugasController;
use App\Http\Controllers\SuratPerjalananDinasController;
use App\Http\Controllers\UserController;
use App\Models\SuratPerintahTugas;
use App\Models\SuratPerjalanan;
use Illuminate\Routing\RouteUri;
use Illuminate\Support\Facades\Route;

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
Route::resource('suratkeluar',SuratKeluarController::class);
Route::get('/', function () {
    return view('dashboard',[
        "title"=>"Dashboard"
    ]);
})->name('home')->middleware("auth");
Route::get('/login',[LoginController::class,'index'])->name('login')->middleware("guest");
Route::post('/login',[LoginController::class,'authenticate']);
Route::get('/logout',[LoginController::class,'logout']);

Route::resource('user',UserController::class)->middleware("auth");
// surat masuk
// Route::delete('/suratmasuk/{suratMasuk}', [SuratMasukController::class, 'destroy'])->name('suratmasuk.destroy');
// Route::get('/suratmasuk/{suratMasuk}/edit', [SuratMasukController::class, 'edit'])->name('suratmasuk.edit');
// Route::put('/suratmasuk/{suratMasuk}', [SuratMasukController::class, 'update'])->name('suratmasuk.update');
Route::resource('suratmasuk',SuratMasukController::class)->middleware("auth");
Route::get('/pimpinan', [PimpinanController::class, 'index'])->name('pimpinan.route')->middleware("auth");
Route::resource('kotas', KotaController::class);
Route::resource('suratkeluar', SuratKeluarController::class)->middleware("auth");
Route::resource('bagians', BagianController::class)->middleware("auth");
// Route::resource('reservasis', ReservasiController::class)->middleware("auth");
Route::get('/surat-keluar/cetak-amplop/{id}', [SuratKeluarController::class, 'cetakAmplop'])->name('suratkeluar.cetak-amplop');
Route::resource('staffs', StaffController::class)->middleware("auth");
Route::resource('suratperjalanan', SuratPerjalananDinasController::class)->middleware("auth");
Route::resource('suratperintah', SuratPerintahTugasController::class)->middleware("auth");
Route::resource('kategoris', KategoriController::class)->middleware("auth");
Route::resource('laporansurat', SuratLaporanDinasController::class)->middleware("auth");
Route::post("suratkeluar/print",[SuratKeluarController::class, 'print'])->name('suratkeluar.print');
Route::post("suratperjalanan/print",[SuratPerjalananDinasController::class, 'print'])->name('suratperjalanan.print');
Route::post("laporansurat/print",[SuratLaporanDinasController::class, 'print'])->name('laporansurat.print');
Route::post("suratperintah/print",[SuratPerintahTugasController::class, 'print'])->name('suratperintah.print');
Route::post("suratmasuk/print",[SuratMasukController::class, 'print'])->name('suratmasuk.print');