<?php

namespace App\Http\Controllers\Api;

use App\DTOs\RegistrarLoteDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoteRequest;
use App\Services\LoteService;
use Illuminate\Http\JsonResponse;

class LoteApiController extends Controller
{
    public function __construct(
        private readonly LoteService $loteService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->loteService->listar(),
        ]);
    }

    /**
     * H2 — Registrar ingreso de lote (evento que suma, sin columna saldo).
     */
    public function store(StoreLoteRequest $request): JsonResponse
    {
        $lote = $this->loteService->registrar(new RegistrarLoteDTO(
            medicamentoId: $request->integer('medicamento_id'),
            codigoLote: $request->string('codigo_lote')->toString(),
            cantidadInicial: $request->integer('cantidad_inicial'),
            fechaVencimiento: $request->string('fecha_vencimiento')->toString(),
        ));

        return response()->json([
            'data' => $lote,
        ], 201);
    }
}
