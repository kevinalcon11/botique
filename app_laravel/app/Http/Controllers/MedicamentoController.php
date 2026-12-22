<?php

namespace App\Http\Controllers;

use App\DTOs\ActualizarUmbralDTO;
use App\DTOs\RegistrarMedicamentoDTO;
use App\Exceptions\ReglaNegocioException;
use App\Http\Requests\StoreMedicamentoRequest;
use App\Http\Requests\UpdateUmbralRequest;
use App\Services\MedicamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MedicamentoController extends Controller
{
    public function __construct(
        private readonly MedicamentoService $medicamentoService,
    ) {}

    public function index(): View
    {
        return view('medicamentos.index', [
            'medicamentos' => $this->medicamentoService->listar(),
        ]);
    }

    public function store(StoreMedicamentoRequest $request): RedirectResponse
    {
        try {
            $medicamento = $this->medicamentoService->registrar(new RegistrarMedicamentoDTO(
                nombre: $request->string('nombre')->toString(),
                diasAviso: $request->filled('dias_aviso') ? $request->integer('dias_aviso') : null,
            ));

            return redirect()
                ->route('medicamentos.index')
                ->with('exito', "Medicamento «{$medicamento->nombre}» registrado correctamente.");
        } catch (ReglaNegocioException $e) {
            return redirect()
                ->route('medicamentos.index')
                ->withInput()
                ->with('error_regla', "{$e->titulo}: {$e->getMessage()}");
        }
    }

    public function updateUmbral(UpdateUmbralRequest $request, int $id): RedirectResponse
    {
        try {
            $diasAviso = $request->boolean('limpiar_umbral')
                ? null
                : ($request->filled('dias_aviso') ? $request->integer('dias_aviso') : null);

            $medicamento = $this->medicamentoService->actualizarUmbral(new ActualizarUmbralDTO(
                medicamentoId: $id,
                diasAviso: $diasAviso,
            ));

            $textoUmbral = $medicamento->dias_aviso === null
                ? 'sin configurar (sin alertas)'
                : "{$medicamento->dias_aviso} días";

            return redirect()
                ->route('medicamentos.index')
                ->with('exito', "Aviso previo de «{$medicamento->nombre}» actualizado a {$textoUmbral}.");
        } catch (ReglaNegocioException $e) {
            return redirect()
                ->route('medicamentos.index')
                ->with('error_regla', "{$e->titulo}: {$e->getMessage()}");
        }
    }
}
