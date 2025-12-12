<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FechasResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'no_de_unidad' => $this->no_de_unidad,
            'no_de_subtema' => $this->no_de_subtema,
            'materia' => $this->materia,
            'grupo' => $this->grupo,
            'periodo' => $this->periodo,
            'rfc' => $this->rfc,
            'fec_inicial_programada_periodo' => $this->fec_inicial_programada_periodo->format('Y-m-d'),
            'fec_final_programada_periodo' => $this->fec_final_programada_periodo->format('Y-m-d'),
            'fecha_inicio_real' => $this->fecha_inicio_real->format('Y-m-d'),
            'fecha_final_real' => $this->fecha_final_real->format('Y-m-d'),
            'fecha_inicial_real_programada_periodo' => $this->fecha_inicial_real_programada_periodo->format('Y-m-d'),
            'fecha_final_real_programada_periodo' => $this->fecha_final_real_programada_periodo->format('Y-m-d'),
        ];
    }
}
