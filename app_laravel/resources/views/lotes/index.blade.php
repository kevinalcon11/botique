@extends('layouts.app')

@section('title', 'Lotes — Botica San Rafael')

@section('content')
    <div class="page-head">
        <div>
            <h2>Ingreso de lotes</h2>
            <p class="subtitle">Registra las entradas de inventario con su fecha de vencimiento. El stock disponible se calcula automáticamente según las dispensaciones.</p>
        </div>
    </div>

    <section class="panel-section">
        <h3>Registrar ingreso de lote</h3>
        <form method="POST" action="{{ route('lotes.store') }}" class="form-grid">
            @csrf
            <div class="field">
                <label for="medicamento_id">Medicamento</label>
                <select id="medicamento_id" name="medicamento_id" required>
                    <option value="">Selecciona un medicamento…</option>
                    @foreach ($medicamentos as $med)
                        <option value="{{ $med->id }}" @selected(old('medicamento_id') == $med->id)>
                            {{ $med->nombre }} ({{ $med->dias_aviso === null ? 'Sin aviso' : $med->dias_aviso.' días' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="codigo_lote">Código de lote</label>
                <input type="text" id="codigo_lote" name="codigo_lote" value="{{ old('codigo_lote') }}" maxlength="50" placeholder="Ej. LOTE-E" required>
            </div>
            <div class="field">
                <label for="cantidad_inicial">Cantidad recibida</label>
                <input type="number" id="cantidad_inicial" name="cantidad_inicial" value="{{ old('cantidad_inicial') }}" min="1" step="1" required>
                <small>Unidades ingresadas (mayor a cero).</small>
            </div>
            <div class="field">
                <label for="fecha_vencimiento">Fecha de vencimiento</label>
                <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" required>
            </div>
            <div class="field">
                <button type="submit" class="btn btn-primary">Registrar lote</button>
            </div>
        </form>
    </section>

    <section class="panel-section">
        <h3>Lotes ingresados</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código de lote</th>
                        <th>Medicamento</th>
                        <th class="num">Cantidad inicial</th>
                        <th>Fecha de vencimiento</th>
                        <th>Stock actual</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lotes as $lote)
                        <tr>
                            <td class="mono">{{ $lote->id }}</td>
                            <td class="mono"><strong>{{ $lote->codigo_lote }}</strong></td>
                            <td>{{ $lote->medicamento->nombre }}</td>
                            <td class="num">{{ $lote->cantidad_inicial }}</td>
                            <td class="mono">{{ substr((string) $lote->fecha_vencimiento, 0, 10) }}</td>
                            <td><a href="{{ route('panel.index') }}" class="link-subtle">Ver en panel →</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">No hay lotes registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
