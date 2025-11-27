@extends('layouts.app2')

@section('title', 'Detalle de fecha y subtema')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Detalle de fecha y subtema</h4>
                    <div>
                        <a href="{{ route('fechassubtemas.edit', $fechasSubtema->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil"></i> Editar
                        </a>
                        <a href="{{ route('fechassubtemas.index') }}"
                           class="btn btn-sm btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tbody>

                            <tr>
                                <th width="30%" class="bg-light"> No. de unidad</th>
                                <td>{{ $fechasSubtema->no_de_unidad }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="bg-light"> No. de subtema</th>
                                <td>{{ $fechasSubtema->no_de_subtema }}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="bg-light"> Materia</th>
                                <td>{{ $fechasSubtema->materia}}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="bg-light"> Periodo</th>
                                <td>{{ $fechasSubtema->periodo}}</td>
                            </tr>
                            <tr>
                                <th width="30%" class="bg-light"> Rfc</th>
                                <td>{{ $fechasSubtema->rfc}}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha inicial programda del periodo</th>
                                <td>

{{ $fechasSubtema->fec_inicial_programada_periodo->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fec_inicial_programada_periodo->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha final programda del periodo</th>
                                <td>
                                    {{ $fechasSubtema->fec_final_programada_periodo->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fec_final_programada_periodo->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha inicial real</th>
                                <td>
                                    {{ $fechasSubtema->fecha_inicio_real->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fecha_inicio_real->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha final real</th>
                                <td>
                                    {{ $fechasSubtema->fecha_final_real->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fecha_final_real->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha inicial real programda del periodo</th>
                                <td>
                                    {{ $fechasSubtema->fecha_inicial_real_programada_periodo->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fecha_inicial_real_programada_periodo->diffForHumans() }})</small>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Fecha final real programda del periodo</th>
                                <td>
                                    {{ $fechasSubtema->fecha_final_real_programada_periodo->format('d/m/Y H:i') }}
                                    <small class="text-muted">({{ $fechasSubtema->fecha_final_real_programada_periodo->diffForHumans() }})</small>
                                </td>
                            </tr>


                        </tbody>
                    </table>

                    <!-- Botón de eliminar -->
                    <div class="mt-3">
                        <form action="{{ route('fechassubtemas.destroy', $fechasSubtema->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Está seguro de eliminar esta feccha?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Eliminar Fecha de subtema
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
