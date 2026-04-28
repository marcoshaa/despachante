<?php

use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Área do cliente
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', fn () => view('dashboard'))->name('dashboard');

    // Consultas (JSON)
    Route::post('/consulta/veiculo',  [ConsultaController::class, 'veiculo'])->name('consulta.veiculo');
    Route::post('/consulta/cnh',      [ConsultaController::class, 'cnh'])->name('consulta.cnh');
    Route::get('/consulta/historico', [ConsultaController::class, 'historico'])->name('consulta.historico');
});

// Área admin
Route::middleware(['auth', 'active', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                         [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/clientes',                 [UserController::class, 'index'])->name('users.index');
    Route::get('/clientes/{user}',          [UserController::class, 'show'])->name('users.show');
    Route::post('/clientes/{user}/creditos',[UserController::class, 'addCredits'])->name('users.credits');
    Route::post('/clientes/{user}/toggle',  [UserController::class, 'toggleActive'])->name('users.toggle');
});

require __DIR__ . '/auth.php';
