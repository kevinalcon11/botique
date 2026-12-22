<?php

namespace App\Http\Controllers;

use App\DTOs\RegistrarLoteDTO;
use App\Exceptions\ReglaNegocioException;
use App\Http\Requests\StoreLoteRequest;
use App\Models\ConfiguracionDss;
use App\Services\LoteService;
use App\Services\MedicamentoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoteController extends Controller
{
    public function __construct(
        private readonly LoteService $loteService,
        private readonly MedicamentoService $medicamentoService,
    ) {}

    public function index(): View
    {
        return view('lotes.index', [
            'lotes' => $this->loteService->listar(),
            'medicamentos' => $this->medicamentoService->listar(),
            'fechaCorte' => ConfiguracionDss::fechaCorte(),
        ]);
    }

    public function store(StoreLoteRequest $request): RedirectResponse
    {
        try {
            $lote = $this->loteService->registrar(new RegistrarLoteDTO(
                medicamentoId: $request->integer('medicamento_id'),
                codigoLote: $request->string('codigo_lote')->toString(),
                cantidadInicial: $request->integer('cantidad_inicial'),
                fechaVencimiento: $request->string('fecha_vencimiento')->toString(),
            ));

            return redirect()
                ->route('lotes.index')
                ->with('exito', "Lote «{$lote->codigo_lote}» registrado con {$lote->cantidad_inicial} unidades iniciales.");
        } catch (ReglaNegocioException $e) {
            return redirect()
                ->route('lotes.index')
                ->withInput()
                ->with('error_regla', "{$e->titulo}: {$e->getMessage()}");
        }
    }
}
