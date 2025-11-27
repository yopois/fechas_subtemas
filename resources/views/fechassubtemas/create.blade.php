
@extends('layouts.app2')
@section('title', 'Nueva Fecha y Subtema')

@section('content')
    <h4>Nueva Fecha y Subtema</h4>

    {{-- Mostrar errores de validación --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>¡Error!</strong> Corrige lo siguiente:
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
     <form action="{{ route('fechassubtemas.store') }}" method="POST">
            @csrf

        <div class="mb-3">
            <label>No. de unidad</label>
            <input type="text" name="no_de_unidad" class="form-control" value="{{ old('no_de_unidad') }}">
            @error('no_de_unidad') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>No de subtemas</label>
            <input type="text" name="no_de_subtema" class="form-control" value="{{ old('no_de_subtema') }}">
            @error('no_de_subtema') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Materia</label>
            <input type="text" name="materia" class="form-control" value="{{ old('materia') }}">
            @error('materia') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Grupo</label>
            <input type="text" name="grupo" class="form-control" value="{{ old('grupo') }}">
            @error('grupo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Periodo</label>
            <input type="text" name="periodo" class="form-control" value="{{ old('periodo') }}">
            @error('periodo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>RFC</label>
            <input type="text" name="rfc" class="form-control" value="{{ old('rfc') }}">
            @error('rfc') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha inicial programada del periodo</label>
            <input type="date" name="fec_inicial_programada_periodo" class="form-control"
                   value="{{ old('fec_inicial_programada_periodo') }}">
            @error('fec_inicial_programada_periodo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha final programada del periodo</label>
            <input type="date" name="fec_final_programada_periodo" class="form-control"
                   value="{{ old('fec_final_programada_periodo') }}">
            @error('fec_final_programada_periodo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha de inicio real</label>
            <input type="date" name="fecha_inicio_real" class="form-control" value="{{ old('fecha_inicio_real') }}">
            @error('fecha_inicio_real') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha final real</label>
            <input type="date" name="fecha_final_real" class="form-control" value="{{ old('fecha_final_real') }}">
            @error('fecha_final_real') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha inicial real programada del periodo</label>
            <input type="date" name="fecha_inicial_real_programada_periodo" class="form-control"
                   value="{{ old('fecha_inicial_real_programada_periodo') }}">
            @error('fecha_inicial_real_programada_periodo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Fecha final real programada del periodo</label>
            <input type="date" name="fecha_final_real_programada_periodo" class="form-control"
                   value="{{ old('fecha_final_real_programada_periodo') }}">
            @error('fecha_final_real_programada_periodo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('fechassubtemas.index') }}">Cancelar</a>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </div>
    </form>
@endsection

