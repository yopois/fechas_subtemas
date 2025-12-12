
@extends('layouts.app2')

@section('title', 'Editar Fechas y Subtemas')

@section('content')
    <h5>Editar Fechas y Subtemas</h5>

    {{-- Mensajes de error generales --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>¡Error!</strong> Por favor, corrige los siguientes problemas:
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('fechassubtemas.update', $fechasSubtema->id) }}" method="POST">
                        @csrf
                        @method('PUT')



        {{-- No de unidad --}}
        <div class="mb-3">
            <label for="no_de_unidad" class="form-label">No. de unidad *</label>
            <input type="number" min="1" class="form-control @error('no_de_unidad') is-invalid @enderror"
                   id="no_de_unidad" name="no_de_unidad"
                   value="{{ old('no_de_unidad', $fechasSubtema->no_de_unidad) }}">
            @error('no_de_unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- No de subtema --}}
        <div class="mb-3">
            <label for="no_de_subtema" class="form-label">No. de subtema *</label>
            <input type="number" min="1" class="form-control @error('no_de_subtema') is-invalid @enderror"
                   id="no_de_subtema" name="no_de_subtema"
                   value="{{ old('no_de_subtema', $fechasSubtema->no_de_subtema) }}">
            @error('no_de_subtema') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Materia --}}
        <div class="mb-3">
            <label for="materia" class="form-label">Materia *</label>
            <input type="text" class="form-control @error('materia') is-invalid @enderror"
                   id="materia" name="materia"
                   value="{{ old('materia', $fechasSubtema->materia) }}">
            @error('materia') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Grupo --}}
        <div class="mb-3">
            <label for="grupo" class="form-label">Grupo *</label>
            <input type="text" class="form-control @error('grupo') is-invalid @enderror"
                   id="grupo" name="grupo"
                   value="{{ old('grupo', $fechasSubtema->grupo) }}">
            @error('grupo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Periodo --}}
        <div class="mb-3">
            <label for="periodo" class="form-label">Periodo *</label>
            <input type="text" class="form-control @error('periodo') is-invalid @enderror"
                   id="periodo" name="periodo"
                   placeholder="Ej.: 2025-1"
                   value="{{ old('periodo', $fechasSubtema->periodo) }}">
            @error('periodo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- RFC --}}
        <div class="mb-3">
            <label for="rfc" class="form-label">RFC</label>
            <input type="text" class="form-control @error('rfc') is-invalid @enderror"
                   id="rfc" name="rfc"
                   value="{{ old('rfc', $fechasSubtema->rfc) }}">
            @error('rfc') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        {{-- Fechas programadas del periodo --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fec_inicial_programada_periodo" class="form-label">Fecha inicial programada del periodo</label>
                <input type="date" class="form-control @error('fec_inicial_programada_periodo') is-invalid @enderror"
                       id="fec_inicial_programada_periodo" name="fec_inicial_programada_periodo"
                       value="{{ old('fec_inicial_programada_periodo', optional($fechasSubtema->fec_inicial_programada_periodo)->format('Y-m-d')) }}">
                @error('fec_inicial_programada_periodo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="fec_final_programada_periodo" class="form-label">Fecha final programada del periodo</label>
                <input type="date" class="form-control @error('fec_final_programada_periodo') is-invalid @enderror"
                       id="fec_final_programada_periodo" name="fec_final_programada_periodo"
                       value="{{ old('fec_final_programada_periodo', optional($fechasSubtema->fec_final_programada_periodo)->format('Y-m-d')) }}">
                @error('fec_final_programada_periodo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Fechas reales --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fecha_inicio_real" class="form-label">Fecha de inicio real</label>
                <input type="date" class="form-control @error('fecha_inicio_real') is-invalid @enderror"
                       id="fecha_inicio_real" name="fecha_inicio_real"
                       value="{{ old('fecha_inicio_real', optional($fechasSubtema->fecha_inicio_real)->format('Y-m-d')) }}">
                @error('fecha_inicio_real') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="fecha_final_real" class="form-label">Fecha final real</label>
                <input type="date" class="form-control @error('fecha_final_real') is-invalid @enderror"
                       id="fecha_final_real" name="fecha_final_real"
                       value="{{ old('fecha_final_real', optional($fechasSubtema->fecha_final_real)->format('Y-m-d')) }}">
                @error('fecha_final_real') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Fechas reales programadas del periodo --}}
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fecha_inicial_real_programada_periodo" class="form-label">Fecha inicial real programada del periodo</label>
                <input type="date" class="form-control @error('fecha_inicial_real_programada_periodo') is-invalid @enderror"
                       id="fecha_inicial_real_programada_periodo" name="fecha_inicial_real_programada_periodo"
                       value="{{ old('fecha_inicial_real_programada_periodo', optional($fechasSubtema->fecha_inicial_real_programada_periodo)->format('Y-m-d')) }}">
                @error('fecha_inicial_real_programada_periodo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="fecha_final_real_programada_periodo" class="form-label">Fecha final real programada del periodo</label>
                <input type="date" class="form-control @error('fecha_final_real_programada_periodo') is-invalid @enderror"
                       id="fecha_final_real_programada_periodo" name="fecha_final_real_programada_periodo"
                       value="{{ old('fecha_final_real_programada_periodo', optional($fechasSubtema->fecha_final_real_programada_periodo)->format('Y-m-d')) }}">
                @error('fecha_final_real_programada_periodo') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('fechassubtemas.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save"></i> Actualizar Aseguradora
                            </button>
                        </div>
                    </form>
@endsection
