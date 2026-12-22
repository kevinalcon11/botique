<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AlertaDssService;
use Illuminate\Http\JsonResponse;

class AlertaDssApiController extends Controller
{
    public function __construct(
        private readonly AlertaDssService $alertaDssService,
    ) {}

    /**
     * H4 — Consultar saldos derivados leyendo exclusivamente v_saldo_lotes.
     */
    public function saldos(): JsonResponse
    {
        return response()->json([
            'data' => $this->alertaDssService->consultarSaldos()->map->toArray()->values(),
        ]);
    }

    /**
     * H6 — Consultar alertas estrictas con su brecha (RN-04, RN-05).
     */
    public function alertas(): JsonResponse
    {
        return response()->json([
            'data' => $this->alertaDssService->consultarAlertas()->map->toArray()->values(),
        ]);
    }

    /**
     * H7 — Panel completo ordenado por brecha descendente.
     */
    public function panel(): JsonResponse
    {
        return response()->json([
            'resumen' => $this->alertaDssService->consultarResumen()->toArray(),
            'data' => $this->alertaDssService->consultarPanel()->map->toArray()->values(),
        ]);
    }

    /**
     * H8 — Resumen ejecutivo que responde la pregunta base.
     */
    public function resumen(): JsonResponse
    {
        return response()->json([
            'data' => $this->alertaDssService->consultarResumen()->toArray(),
        ]);
    }
}
