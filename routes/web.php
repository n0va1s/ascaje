<?php

use App\Http\Controllers\FinanceiroController;
use App\Http\Controllers\ContatoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\AssociadoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiretorController;
use App\Http\Controllers\TipoTemaController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');

Route::post(
    '/',
    [HomeController::class, 'contato']
)->name('home.contato');

/*
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
*/
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::resources([
        'associado' => AssociadoController::class,
        'diretor' => DiretorController::class,
        'contato' => ContatoController::class,
        'noticia' => NoticiaController::class,
        'financeiro' => FinanceiroController::class,
        '/configuracoes/tema' => TipoTemaController::class,
    ]);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/remessa/240/run', [FinanceiroController::class, 'remessa240'])->name('remessa.240');
    Route::post('/remessa/750/run', [FinanceiroController::class, 'remessa750'])->name('remessa.750');
    Route::post('/retorno/run', [FinanceiroController::class, 'retorno'])->name('retorno.run');
    Route::post('/extrato/run', [FinanceiroController::class, 'extrato'])->name('extrato.run');
});

require __DIR__ . '/auth.php';
