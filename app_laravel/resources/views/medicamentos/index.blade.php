@extends('layouts.app')

@section('title', 'Medicamentos — Botica San Rafael')

@section('content')
    <div class="page-head">
        <div>
            <h2>Catálogo de medicamentos</h2>
            <p class="subtitle">Administra los productos farmacéuticos y define los días de anticipación para las alertas de vencimiento.</p>
        </div>
    </div>

    <section class="panel-section">
        <h3>Registrar nuevo medicamento</h3>
        <form method="POST" action="{{ route('medicamentos.store') }}" class="form-grid">
            @csrf
            <div class="field">
                <label for="nombre">Nombre del medicamento</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="150" placeholder="Ej. Amoxicilina 500mg" required>
            </div>
            <div class="field">
                <label for="dias_aviso">Días de aviso previo (opcional)</label>
                <input type="number" id="dias_aviso" name="dias_aviso" value="{{ old('dias_aviso') }}" min="1" step="1" placeholder="Opcional">
                <small>Si se deja vacío, el producto no generará alertas.</small>
            </div>
            <div class="field">
                <button type="submit" class="btn btn-primary">Registrar medicamento</button>
            </div>
        </form>
    </section>

    <section class="panel-section">
        <h3>Medicamentos registrados</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Medicamento</th>
                        <th class="num">Lotes</th>
                        <th>Aviso actual</th>
                        <th>Configurar aviso (días)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($medicamentos as $med)
                        <tr>
                            <td class="mono">{{ $med->id }}</td>
                            <td><strong>{{ $med->nombre }}</strong></td>
                            <td class="num">{{ $med->lotes_count }}</td>
                            <td>
                                @if ($med->dias_aviso === null)
                                    <span class="badge badge-sin_umbral">Sin configurar</span>
                                @else
                                    <strong>{{ $med->dias_aviso }} días</strong>
                                @endif
                            </td>
                            <td>
                                <div class="inline-form">
                                    <form method="POST" action="{{ route('medicamentos.umbral', $med->id) }}" class="inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            name="dias_aviso"
                                            min="1"
                                            step="1"
                                            value="{{ $med->dias_aviso }}"
                                            placeholder="Días"
                                            aria-label="Días de aviso para {{ $med->nombre }}"
                                        >
                                        <button type="submit" class="btn btn-primary btn-sm">Guardar</button>
                                    </form>
                                    <form method="POST" action="{{ route('medicamentos.umbral', $med->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="limpiar_umbral" value="1">
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Quitar alerta para este medicamento">Sin aviso</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">No hay medicamentos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
