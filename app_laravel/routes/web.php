<?php

use App\Http\Controllers\DispensacionController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\PanelDssController;
use Illuminate\Support\Facades\Route;

// H4, H6, H7 y H8 — Panel DSS, alertas estrictas y resumen
Route::get('/', [PanelDssController::class, 'index'])->name('panel.index');
Route::get('/alertas', [PanelDssController::class, 'alertas'])->name('panel.alertas');

// H1 y H5 — Catálogo de medicamentos y configuración de umbral dias_aviso
Route::get('/medicamentos', [MedicamentoController::class, 'index'])->name('medicamentos.index');
Route::post('/medicamentos', [MedicamentoController::class, 'store'])->name('medicamentos.store');
Route::patch('/medicamentos/{id}/umbral', [MedicamentoController::class, 'updateUmbral'])->name('medicamentos.umbral');

// H2 — Ingreso de lotes (evento que suma, sin columna saldo)
Route::get('/lotes', [LoteController::class, 'index'])->name('lotes.index');
Route::post('/lotes', [LoteController::class, 'store'])->name('lotes.store');

// H3 — Dispensaciones (evento que resta, con rechazo RN-02 / RN-03)
Route::get('/dispensaciones', [DispensacionController::class, 'index'])->name('dispensaciones.index');
Route::post('/dispensaciones', [DispensacionController::class, 'store'])->name('dispensaciones.store');
