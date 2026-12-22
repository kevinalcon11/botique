@extends('layouts.app')

@section('title', $soloAlertas ? 'Alertas de Vencimiento — Botica San Rafael' : 'Panel de Vencimientos — Botica San Rafael')

@section('content')
    @php
        $etiquetasEstado = [
            'EN_ALERTA' => 'En alerta',
            'VIGENTE' => 'Vigente',
            'SIN_UMBRAL' => 'Sin umbral',
            'VENCIDO' => 'Vencido',
            'AGOTADO' => 'Agotado',
        ];
    @endphp

    <div class="page-head">
        <div>
            <h2>{{ $soloAlertas ? 'Lotes en alerta de vencimiento' : 'Panel de lotes próximos a vencer' }}</h2>
            <p class="subtitle">Seguimiento en tiempo real del stock disponible y prioridad de revisión para devolución o promoción.</p>
        </div>
        <div class="tabs">
            <a href="{{ route('panel.index') }}" class="btn {{ !$soloAlertas ? 'btn-primary' : 'btn-secondary' }}">Todos los lotes</a>
            <a href="{{ route('panel.alertas') }}" class="btn {{ $soloAlertas ? 'btn-primary' : 'btn-secondary' }}">Solo en alerta</a>
        </div>
    </div>

    <div class="question-box">
        @if ($resumen->lotesEnAlerta > 0)
            Al <strong>{{ $resumen->fechaCorte }}</strong> hay
            <strong>{{ $resumen->lotesEnAlerta }}</strong> {{ $resumen->lotesEnAlerta === 1 ? 'lote' : 'lotes' }}
            que {{ $resumen->lotesEnAlerta === 1 ? 'requiere' : 'requieren' }} revisión prioritaria para devolución o promoción,
            con una brecha acumulada de <strong>{{ $resumen->brechaTotal }} días</strong>.
        @else
            Al <strong>{{ $resumen->fechaCorte }}</strong> no hay lotes en alerta de vencimiento.
        @endif
    </div>

    <section class="cards" aria-label="Resumen de inventario">
        <div class="card kpi-danger">
            <div class="kpi-label">Lotes en alerta</div>
            <div class="kpi-value">{{ $resumen->lotesEnAlerta }}</div>
            <div class="kpi-note">Por debajo del aviso configurado</div>
        </div>
        <div class="card kpi-warn">
            <div class="kpi-label">Brecha total</div>
            <div class="kpi-value">{{ $resumen->brechaTotal }} d</div>
            <div class="kpi-note">Días de anticipación faltantes</div>
        </div>
        <div class="card kpi-primary">
            <div class="kpi-label">Fecha de evaluación</div>
            <div class="kpi-value" style="font-size: 1.5rem;">{{ $resumen->fechaCorte }}</div>
            <div class="kpi-note">Referencia del control de vencimientos</div>
        </div>
        <div class="card">
            <div class="kpi-label">Resumen por estado</div>
            <div class="kpi-value" style="font-size: 1.05rem; margin-top: 10px; line-height: 1.7;">
                Vigentes: {{ $resumen->lotesVigentes }} · Sin umbral: {{ $resumen->lotesSinUmbral }}<br>
                Vencidos: {{ $resumen->lotesVencidos }} · Agotados: {{ $resumen->lotesAgotados }}
            </div>
        </div>
    </section>

    <section class="panel-section">
        <h3>{{ $soloAlertas ? 'Lotes prioritarios ordenados por brecha' : 'Inventario y vencimientos por lote' }}</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Lote</th>
                        <th>Medicamento</th>
                        <th class="num">Aviso (días)</th>
                        <th class="num">Inicial</th>
                        <th class="num">Dispensado</th>
                        <th class="num">Disponible</th>
                        <th>Vencimiento</th>
                        <th class="num">Días rest.</th>
                        <th>Estado</th>
                        <th class="num">Brecha (d)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lotes as $lote)
                        <tr class="{{ $lote->enAlerta ? 'row-alerta' : '' }}">
                            <td class="mono"><strong>{{ $lote->codigoLote }}</strong></td>
                            <td>{{ $lote->medicamento }}</td>
                            <td class="num">{{ $lote->diasAviso ?? 'Sin configurar' }}</td>
                            <td class="num">{{ $lote->cantidadInicial }}</td>
                            <td class="num">{{ $lote->totalDispensado }}</td>
                            <td class="num"><strong>{{ $lote->saldoDisponible }}</strong></td>
                            <td class="mono">{{ $lote->fechaVencimiento }}</td>
                            <td class="num">{{ $lote->diasRestantes }}</td>
                            <td>
                                <span class="badge badge-{{ strtolower($lote->estado) }}">
                                    {{ $etiquetasEstado[$lote->estado] ?? $lote->estado }}
                                </span>
                            </td>
                            <td class="num">
                                @if ($lote->brecha > 0)
                                    <strong style="color: var(--danger);">{{ $lote->brecha }}</strong>
                                @else
                                    0
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty">
                                {{ $soloAlertas ? 'No hay lotes en alerta en este momento.' : 'Aún no hay lotes registrados en el sistema.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
