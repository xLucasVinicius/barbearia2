<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Depois de entrar, cada perfil vai para a sua tela inicial.
    Route::get('dashboard', fn (Request $request) => redirect()->route($request->user()->role->homeRoute()))
        ->name('dashboard');

    Route::middleware('role:owner')->group(function () {
        Route::view('painel', 'owner.dashboard')->name('owner.dashboard');
    });

    Route::middleware('role:owner,barber')->group(function () {
        Route::view('agenda', 'barber.schedule')->name('schedule');
    });

    Route::middleware('role:client')->group(function () {
        Route::view('meus-agendamentos', 'client.appointments')->name('client.appointments');
    });
});

require __DIR__.'/settings.php';
