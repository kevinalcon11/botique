<?php

namespace App\Http\Controllers\Api;

use App\DTOs\RegistrarDispensacionDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDispensacionRequest;
use App\Services\DispensacionService;
use Illuminate\Http\JsonResponse;

class DispensacionApiController extends Controller
{
    public function __construct(
        private readonly DispensacionService $dispensacionService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->dispensacionService->listarRecientes(),
        ]);
    }

    /**
     * H3 — Registrar dispensación con transacción FOR UPDATE y regla de rechazo (RN-02, RN-03).
     */
    public function store(StoreDispensacionRequest $request): JsonResponse
    {
        $resultado = $this->dispensacionService->registrar(new RegistrarDispensacionDTO(
            loteId: $request->integer('lote_id'),
            cantidad: $request->integer('cantidad'),
            fechaDispensacion: $request->string('fecha_dispensacion')->toString(),
            observacion: $request->input('observacion'),
        ));

        return response()->json([
            'data' => [
                'dispensacion' => $resultado['dispensacion'],
                'saldo_actualizado' => $resultado['saldo']->toArray(),
            ],
        ], 201);
    }
}
