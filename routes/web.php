<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});


// ─── PROTECTED ROUTES (harus login) ─────────────────────────
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
])->group(function () {

    // ── Dashboard (semua role) ─────────────────────────
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return view('admin.dashboard');
        }
        if ($user->isPmik()) {
            $rekamMedis = \App\Models\RekamMedis::latest()->take(5)->get();
            $totalRm = \App\Models\RekamMedis::count();
            return view('pmik.dashboard', compact('rekamMedis', 'totalRm'));
        }
        if ($user->isDokter()) {
            return view('dokter.dashboard');
        }
        if ($user->isPerawat()) {
            return view('perawat.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');


    Route::get('/triage', function () {
        $user = Auth::user();
        if ($user->isAdmin()) return view('admin.triage');
        if ($user->isDokter()) return view('dokter.triage');
        if ($user->isPerawat()) return view('perawat.triage');
        abort(403);
    })->middleware('role:dokter,perawat,admin')
      ->name('triage');

    Route::post('/triage/store', function (Illuminate\Http\Request $request) {
        return redirect()->route('triage.cetak')->with('triage_data', $request->all());
    })->middleware('role:perawat,admin,dokter')->name('triage.store');

    Route::get('/triage/cetak', function () {
        if (!session('triage_data')) return redirect()->route('triage');
        return view('perawat.triage_cetak', ['data' => session('triage_data')]);
    })->middleware('role:perawat,admin,dokter')->name('triage.cetak');


    Route::get('/registrasi', function () {
        $user = Auth::user();
        if ($user->isAdmin()) return view('admin.registrasi');
        if ($user->isPmik()) return view('pmik.registrasi');
        if ($user->isPerawat()) return view('perawat.registrasi');
        abort(403);
    })->middleware('role:perawat,pmik,admin')
      ->name('registrasi');


    Route::resource('rekam-medis', App\Http\Controllers\RekamMedisController::class)
        ->middleware('role:pmik,dokter,admin')
        ->names('rekam.medis');


    Route::get('/monitoring', function () {
        $user = Auth::user();
        $rekamMedis = \App\Models\RekamMedis::latest()->get();

        if ($user->isAdmin()) {
            return view('admin.monitoring', compact('rekamMedis'));
        }
        if ($user->isPmik()) {
            return view('pmik.monitoring', compact('rekamMedis'));
        }
        if ($user->isDokter()) {
            return view('dokter.monitoring', compact('rekamMedis'));
        }
        if ($user->isPerawat()) {
            return view('perawat.monitoring', compact('rekamMedis'));
        }

        abort(403);
    })->middleware('role:dokter,perawat,pmik,admin')
      ->name('monitoring');


    // ── Admin Routes ─────────────────────────
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {

            // manajemen user
            Route::get('/users', [AdminController::class, 'index'])
                ->name('users');

            Route::post('/users', [AdminController::class, 'store'])
                ->name('users.store');

            // fitur lama
            Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])
                ->name('update-role');

            Route::delete('/users/{user}', [AdminController::class, 'destroy'])
                ->name('delete-user');

        });

});