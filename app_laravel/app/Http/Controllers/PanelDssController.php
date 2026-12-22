<?php

namespace App\Http\Controllers;

use App\Services\AlertaDssService;
use Illuminate\View\View;

class PanelDssController extends Controller
{
    public function __construct(
        private readonly AlertaDssService $alertaDssService,
    ) {}

    /**
     * H4, H7 y H8 — Panel principal ordenado por brecha DESC + resumen ejecutivo.
     */
    public function index(): View
    {
        return view('panel.index', [
            'resumen' => $this->alertaDssService->consultarResumen(),
            'lotes' => $this->alertaDssService->consultarPanel(),
            'soloAlertas' => false,
        ]);
    }

    /**
     * H6 — Vista filtrada exclusivamente con lotes en alerta estricta (RN-04, RN-05).
     */
    public function alertas(): View
    {
        return view('panel.index', [
            'resumen' => $this->alertaDssService->consultarResumen(),
            'lotes' => $this->alertaDssService->consultarAlertas(),
            'soloAlertas' => true,
        ]);
    }
}
