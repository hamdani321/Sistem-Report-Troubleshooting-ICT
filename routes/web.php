<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengaduanController as AdminPengaduanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Teknisi\DashboardController as TeknisiDashboardController;
use App\Http\Controllers\Teknisi\PenugasanController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PengaduanController as UserPengaduanController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource("pengaduan", UserPengaduanController::class);
Route::resource("admin-pengaduan", AdminPengaduanController::class);

// Route::get('/', [AuthController::class, "index"])->name('login');

Route::post("/auth", [AuthController::class, "auth"]);

// Route::get('/logout', [AuthController::class, "logout"]);

Route::get('/registrasi', [AuthController::class, "registrasi"]);

Route::post('/register', [AuthController::class, "register"]);

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, "index"])->name('admin.dashboard');
    Route::get('/admin/pengaduan', [AdminPengaduanController::class, "index"]);
    Route::get('/admin/dashboard/tahun/{tahun}', [AdminDashboardController::class, "dashboard_pertahun"]);
    // Route::pat('/admin/edit-pengaduan', AdminPengaduanController::class, "edit_pengaduan");
    Route::get('/admin/set-teknisi/{id}/{teknisiId}', [AdminPengaduanController::class, "set_teknisi"]);
    Route::get('/admin/detail-pengaduan/{pengaduanId}', [AdminPengaduanController::class, "detail_pengaduan"]);
    Route::get('/admin/data-export/{start}/{end}', [AdminPengaduanController::class, "get_data_export"]);
    Route::get('/admin/pengaduan/download-pdf/{start_date}/{end_date}', [AdminPengaduanController::class, "download_pdf"]);

    Route::get('/admin/users', [UserController::class, "index"]);
    Route::get('/admin/users/tambah', [UserController::class, 'form_tambah_user']);
    Route::post('/admin/users/tambah', [UserController::class, 'tambah']);
    Route::delete('/admin/users/hapus', [UserController::class, "hapus"]);
});

Route::middleware(['auth', 'role:teknisi'])->group(function () {
    Route::get('/teknisi/dashboard', [TeknisiDashboardController::class, "dashboard"])->name('teknisi.dashboard');
    Route::get('/teknisi/penugasan', [PenugasanController::class, "penugasan"]);
    Route::get('/teknisi/detail-pengaduan/{pengaduanId}', [PenugasanController::class, "detail_pengaduan"]);
    Route::post('/teknisi/edit-keterangan', [PenugasanController::class, "edit_keterangan"]);
    Route::get('/teknisi/set-prioritas/{pengaduanId}/{prioritas}', [PenugasanController::class, "set_prioritas"]);
    Route::get('/teknisi/get-total-pengaduan', [TeknisiDashboardController::class, "get_total_pengaduan"]);
    Route::get('/teknisi/get-total-rekap', [TeknisiDashboardController::class, "get_total_rekap_prioritas"]);
    Route::post('/admin/download-rekap-bulanan', [AdminPengaduanController::class, "download_rekap_bulanan"]);
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, "index"])->name('user.dashboard');
    Route::get('/user/pengaduan', [UserPengaduanController::class, "index"]);
    Route::get('/user/form-pengaduan', [UserPengaduanController::class, "form_pengaduan"]);
    Route::post('/user/add-pengaduan', [UserPengaduanController::class, "create"]);
    Route::get('/user/detail-pengaduan/{pengaduanId}', [UserPengaduanController::class, "detail_pengaduan"]);

    Route::post('/user/kirim-ulasan', [UserPengaduanController::class, 'kirim_ulasan'])->name('user.kirim.ulasan');
});


require __DIR__ . '/auth.php';
