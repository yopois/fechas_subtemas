@extends('layouts.app2')

@section('title', 'Fechas y Subtemas')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Fechas Subtemas</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('fechassubtemas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nuevo registro
            </a>
        </div>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabla -->
    <div class="card">
        <div class="card-body">
            @if($fechasSubtemas->count() > 0)
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>No. de Unidad</th>
                    <th>No. de Subtema</th>
                    <th>Materia</th>
                    <th>Grupo</th>
                    <th>Periodo</th>
                    <th>RFC</th>
                    <th>Fecha Inicial Programada de periodo</th>
                    <th>Fecha Final Programada de periodo</th>
                    <th>Fecha Inicio Real</th>
                    <th>Fecha Final Real</th>
                    <th>Fecha Inicial Real Programada</th>
                    <th>Fecha Final Real Programada</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fechasSubtemas as $fecha)
                    <tr>
                        <td>{{ $fecha->id }}</td>
                        <td>{{ $fecha->no_de_unidad }}</td>
                        <td>{{ $fecha->no_de_subtema }}</td>
                        <td>{{ $fecha->materia }}</td>
                        <td>{{ $fecha->grupo }}</td>
                        <td>{{ $fecha->periodo }}</td>
                        <td>{{ $fecha->rfc }}</td>
                        <td>{{ $fecha->fec_inicial_programada_periodo }} </td>
                        <td>{{ $fecha->fec_final_programada_periodo }} </td>
                        <td>{{ $fecha->fecha_inicio_real }}</td>
                        <td>{{ $fecha->fecha_final_real }}</td>
                        <td>{{ $fecha->fecha_inicial_real_programada_periodo }}</td>
                        <td>{{ $fecha->fecha_final_real_programada_periodo }}</td>
                        <td>

                        <div class="btn-group" role="group">
                                            <a href="{{ route('fechassubtemas.show', $fecha->id) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Ver
                                            </a>
                                            <a href="{{ route('fechassubtemas.edit', $fecha->id) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i> Editar
                                            </a>
                                            <form action="{{ route('fechassubtemas.destroy', $fecha->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('¿Está seguro de eliminar este registro?')">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $fechasSubtemas->links() }}
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> No hay fechas de subtemas registradas.
                    <a href="{{ route('fechassubtemas.create') }}">Crear la primera</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
