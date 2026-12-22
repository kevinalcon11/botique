@extends('layouts.app')

@section('title', 'Dispensaciones — Botica San Rafael')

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
            <h2>Dispensaciones</h2>
            <p class="subtitle">Registra las salidas de unidades por lote. El sistema impide dispensar lotes vencidos o cantidades superiores al stock disponible.</p>
        </div>
    </div>

    <section class="panel-section">
        <h3>Registrar dispensación</h3>
        <form method="POST" action="{{ route('dispensaciones.store') }}" class="form-grid">
            @csrf
            <div class="field" style="grid-column: span 2;">
                <label for="lote_id">Lote disponible</label>
                <select id="lote_id" name="lote_id" required>
                    <option value="">Selecciona un lote…</option>
                    @foreach ($saldos as $lote)
                        <option value="{{ $lote->loteId }}" @selected(old('lote_id') == $lote->loteId)>
                            {{ $lote->codigoLote }} — {{ $lote->medicamento }} | Disponible: {{ $lote->saldoDisponible }} | Vence: {{ $lote->fechaVencimiento }} ({{ $etiquetasEstado[$lote->estado] ?? $lote->estado }})
                        </option>
                    @endforeach
                </select>
                <small>Fecha de evaluación actual: {{ $fechaCorte }}.</small>
            </div>
            <div class="field">
                <label for="cantidad">Cantidad a dispensar</label>
                <input type="number" id="cantidad" name="cantidad" value="{{ old('cantidad') }}" step="1" required>
                <small>Entero mayor a cero y hasta el disponible.</small>
            </div>
            <div class="field">
                <label for="fecha_dispensacion">Fecha de dispensación</label>
                <input type="date" id="fecha_dispensacion" name="fecha_dispensacion" value="{{ old('fecha_dispensacion', $fechaCorte) }}" required>
            </div>
            <div class="field">
                <label for="observacion">Observación (opcional)</label>
                <input type="text" id="observacion" name="observacion" value="{{ old('observacion') }}" maxlength="255" placeholder="Ej. Dispensación mostrador">
            </div>
            <div class="field">
                <button type="submit" class="btn btn-primary">Registrar dispensación</button>
            </div>
        </form>
    </section>

    <section class="panel-section">
        <h3>Historial reciente de dispensaciones</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lote</th>
                        <th>Medicamento</th>
                        <th class="num">Cantidad</th>
                        <th>Fecha</th>
                        <th>Observación</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dispensaciones as $disp)
                        <tr>
                            <td class="mono">{{ $disp->id }}</td>
                            <td class="mono"><strong>{{ $disp->lote->codigo_lote }}</strong></td>
                            <td>{{ $disp->lote->medicamento->nombre }}</td>
                            <td class="num">{{ $disp->cantidad }}</td>
                            <td class="mono">{{ substr((string) $disp->fecha_dispensacion, 0, 10) }}</td>
                            <td>{{ $disp->observacion ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">No hay dispensaciones registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
