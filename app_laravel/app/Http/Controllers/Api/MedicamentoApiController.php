<?php

namespace App\Http\Controllers\Api;

use App\DTOs\ActualizarUmbralDTO;
use App\DTOs\RegistrarMedicamentoDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMedicamentoRequest;
use App\Http\Requests\UpdateUmbralRequest;
use App\Services\MedicamentoService;
use Illuminate\Http\JsonResponse;

class MedicamentoApiController extends Controller
{
    public function __construct(
        private readonly MedicamentoService $medicamentoService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => $this->medicamentoService->listar(),
        ]);
    }

    /**
     * H1 — Registrar medicamento en el catálogo.
     */
    public function store(StoreMedicamentoRequest $request): JsonResponse
    {
        $medicamento = $this->medicamentoService->registrar(new RegistrarMedicamentoDTO(
            nombre: $request->string('nombre')->toString(),
            diasAviso: $request->filled('dias_aviso') ? $request->integer('dias_aviso') : null,
        ));

        return response()->json([
            'data' => $medicamento,
        ], 201);
    }

    /**
     * H5 — Configurar o limpiar (NULL) el umbral dias_aviso por medicamento.
     */
    public function updateUmbral(UpdateUmbralRequest $request, int $id): JsonResponse
    {
        $medicamento = $this->medicamentoService->actualizarUmbral(new ActualizarUmbralDTO(
            medicamentoId: $id,
            diasAviso: $request->filled('dias_aviso') ? $request->integer('dias_aviso') : null,
        ));

        return response()->json([
            'data' => $medicamento,
        ]);
    }
}
