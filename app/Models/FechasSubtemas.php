<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FechasSubtemas extends Model
{
    protected $table = 'fechas_subtemas';
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'no_de_unidad',
        'no_de_subtema',
        'materia',
        'grupo',
        'periodo',
        'rfc',
        'fec_inicial_programada_periodo',
        'fec_final_programada_periodo',
        'fecha_inicio_real',
        'fecha_final_real',
        'fecha_inicial_real_programada_periodo',
        'fecha_final_real_programada_periodo'
    ];

    // Casteo para convertir a Carbon automáticamente
    protected $casts = [
        'fec_inicial_programada_periodo' => 'datetime',
        'fec_final_programada_periodo' => 'datetime',
        'fecha_inicio_real' => 'datetime',
        'fecha_final_real' => 'datetime',
        'fecha_inicial_real_programada_periodo' => 'datetime',
        'fecha_final_real_programada_periodo' => 'datetime'
    ];
}


