<?php

use App\Http\Controllers\Api\AlertaDssApiController;
use App\Http\Controllers\Api\DispensacionApiController;
use App\Http\Controllers\Api\LoteApiController;
use App\Http\Controllers\Api\MedicamentoApiController;
use Illuminate\Support\Facades\Route;

// H1 & H5 — Medicamentos y configuración de umbral dias_aviso
Route::get('/medicamentos', [MedicamentoApiController::class, 'index']);
Route::post('/medicamentos', [MedicamentoApiController::class, 'store']);
Route::patch('/medicamentos/{id}/umbral', [MedicamentoApiController::class, 'updateUmbral']);

// H2 — Lotes (evento que suma, sin columna saldo)
Route::get('/lotes', [LoteApiController::class, 'index']);
Route::post('/lotes', [LoteApiController::class, 'store']);

// H3 — Dispensaciones (evento que resta, con rechazo RN-02 / RN-03)
Route::get('/dispensaciones', [DispensacionApiController::class, 'index']);
Route::post('/dispensaciones', [DispensacionApiController::class, 'store']);

// H4, H6, H7 & H8 — Consultas DSS desde la vista SQL v_saldo_lotes
Route::get('/saldos', [AlertaDssApiController::class, 'saldos']);
Route::get('/alertas', [AlertaDssApiController::class, 'alertas']);
Route::get('/panel', [AlertaDssApiController::class, 'panel']);
Route::get('/resumen', [AlertaDssApiController::class, 'resumen']);
