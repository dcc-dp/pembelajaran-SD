
<?php

use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\KurikulumController;
use App\Http\Controllers\Admin\PaketLanggananController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\KategoriDokumenController;
use App\Http\Controllers\Admin\JenisDokumenController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RepositoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guest\FaqController as GuestFaqController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\PaketLanggananController as GuestPaketLanggananController;
use App\Http\Controllers\Guest\PreviewMateriController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\RepositoryController as GuruRepositoryController;
use App\Http\Controllers\Guru\LanggananController as GuruLanggananController;
use App\Http\Controllers\Admin\LanggananController as AdminLanggananController;
use App\Http\Controllers\Admin\PembayaranController;
use Illuminate\Support\Facades\Route;


// ==========================================
// HALAMAN GUEST
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('guest.home');

Route::get('/tentang', function () {
    return view('guest.tentang.index');
})->name('guest.tentang');

Route::get('/paket-langganan', [GuestPaketLanggananController::class, 'index'])
    ->name('guest.paket-langganan');

Route::get('/preview-materi', [PreviewMateriController::class, 'index'])
    ->name('guest.preview-materi');

Route::get('/preview-materi/detail/{id?}', [PreviewMateriController::class, 'show'])
    ->name('guest.preview-materi.show');

Route::get('/faq', [GuestFaqController::class, 'index'])
    ->name('guest.faq');


// ==========================================
// DASHBOARD
// ==========================================

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ==========================================
// HALAMAN GURU
// ==========================================

Route::post('/midtrans/callback', [GuruLanggananController::class, 'callback'])
    ->name('midtrans.callback');

Route::middleware(['auth'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [GuruDashboardController::class, 'index'])
            ->name('dashboard.index');

        Route::get('/repository', [GuruRepositoryController::class, 'index'])
            ->name('repository.index');

        Route::get('/repository/{repository}', [GuruRepositoryController::class, 'show'])
            ->name('repository.show');

        Route::get('/repository/{repository}/download', [GuruRepositoryController::class, 'download'])
            ->name('repository.download');

        Route::get('/langganan', [GuruLanggananController::class, 'index'])
            ->name('langganan.index');

        Route::post('/langganan', [GuruLanggananController::class, 'store'])
            ->name('langganan.store');

        Route::get('/langganan/{pembayaran}/check-status', [GuruLanggananController::class, 'checkStatus'])
            ->name('langganan.check-status');
    });


// ==========================================
// PROFIL PENGGUNA
// ==========================================

Route::middleware('auth')->group(function () {

    // Menampilkan halaman profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Mengubah informasi profil
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Upload dan mengganti foto profil
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    // Menghapus akun
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});


// ==========================================
// HALAMAN ADMIN
// ==========================================

Route::middleware(['auth', 'role:Super Admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Profil Admin
    Route::get('/admin/profile', [AdminProfileController::class, 'index'])
        ->name('admin.profile');

    Route::put('/admin/profile', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');

    // UI Kit
    Route::get('/admin/ui-kit', function () {
        return view('admin.ui-kit');
    })->name('admin.ui-kit');


    // Repository
    Route::get('/admin/repository/{repository}/download', [RepositoryController::class, 'download'])
        ->name('admin.repository.download');

    Route::resource(
        'admin/repository',
        RepositoryController::class
    )->names('admin.repository');


    // Kurikulum
    Route::resource(
        'admin/kurikulum',
        KurikulumController::class
    )->names('admin.kurikulum');


    // Paket Langganan
    Route::resource(
        'admin/paket-langganan',
        PaketLanggananController::class
    )->names('admin.paket-langganan');


    // Langganan dan Pembayaran
    Route::get('/admin/langganan', [AdminLanggananController::class, 'index'])
        ->name('admin.langganan.index');

    Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])
        ->name('admin.pembayaran.index');

    Route::post('/admin/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])
        ->name('admin.pembayaran.verifikasi');

    Route::post('/admin/pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])
        ->name('admin.pembayaran.tolak');


    // Semester
    Route::resource('/admin/semester', SemesterController::class)
        ->names('admin.semester');


    // Kelas
    Route::resource('/admin/kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas'])
        ->names('admin.kelas');


    // Mata Pelajaran
    Route::resource('/admin/mata-pelajaran', MataPelajaranController::class)
        ->names('admin.mata-pelajaran');


    // Kategori Dokumen
    Route::resource('/admin/kategori-dokumen', KategoriDokumenController::class)
        ->names('admin.kategori-dokumen');


    // Jenis Dokumen
    Route::resource('/admin/jenis-dokumen', JenisDokumenController::class)
        ->parameters(['jenis-dokumen' => 'jenisDokumen'])
        ->names('admin.jenis-dokumen');


    // FAQ
    Route::resource(
        'admin/faq',
        FaqController::class
    )->names('admin.faq');

});


// ==========================================
// AUTHENTICATION
// ==========================================

require __DIR__.'/auth.php';
