<?php

namespace App\Http\Controllers;

use App\DTOs\RegistrarDispensacionDTO;
use App\Exceptions\ReglaNegocioException;
use App\Http\Requests\StoreDispensacionRequest;
use App\Models\ConfiguracionDss;
use App\Services\AlertaDssService;
use App\Services\DispensacionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DispensacionController extends Controller
{
    public function __construct(
        private readonly DispensacionService $dispensacionService,
        private readonly AlertaDssService $alertaDssService,
    ) {}

    public function index(): View
    {
        return view('dispensaciones.index', [
            'saldos' => $this->alertaDssService->consultarSaldos(),
            'dispensaciones' => $this->dispensacionService->listarRecientes(25),
            'fechaCorte' => ConfiguracionDss::fechaCorte(),
        ]);
    }

    public function store(StoreDispensacionRequest $request): RedirectResponse
    {
        try {
            $resultado = $this->dispensacionService->registrar(new RegistrarDispensacionDTO(
                loteId: $request->integer('lote_id'),
                cantidad: $request->integer('cantidad'),
                fechaDispensacion: $request->string('fecha_dispensacion')->toString(),
                observacion: $request->input('observacion'),
            ));

            $saldo = $resultado['saldo'];

            return redirect()
                ->route('dispensaciones.index')
                ->with(
                    'exito',
                    "Dispensación registrada en {$saldo->codigoLote}. Nuevo stock disponible: {$saldo->saldoDisponible} unidades."
                );
        } catch (ReglaNegocioException $e) {
            return redirect()
                ->route('dispensaciones.index')
                ->withInput()
                ->with('error_regla', "{$e->titulo}: {$e->getMessage()}");
        }
    }
}
