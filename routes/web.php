<?php               //Nama : Puspitasari Alfaris_202312032

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/** Dashboard */
Route::get('/dashboard', function () {
    return redirect()->route('pengaduan.index');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| ROUTE PENGADUAN (CRUD)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // LIST PENGADUAN
    Route::get('/pengaduan', [PengaduanController::class, 'index'])
        ->name('pengaduan.index');

    // FORM CREATE
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])
        ->name('pengaduan.create');

    // STORE
    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

    // FORM EDIT
    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
        ->name('pengaduan.edit');

    // UPDATE
    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
        ->name('pengaduan.update');

    // DELETE
    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
        ->name('pengaduan.destroy');

    /*
    |--------------------------------------------------------------------------
    | EXPORT (ADMIN ONLY)
    |--------------------------------------------------------------------------
    */
    Route::get('/pengaduan-export-excel', [PengaduanController::class, 'exportExcel'])
        ->middleware('admin')
        ->name('pengaduan.exportExcel');

    Route::get('/pengaduan-export-pdf', [PengaduanController::class, 'exportPDF'])
        ->middleware('admin')
        ->name('pengaduan.exportPDF');
});


/*
|--------------------------------------------------------------------------
| PROFILE ROUTE (DEFAULT LARAVEL BREEZE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
