<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use Illuminate\Database\Eloquent\Model;

class Propuestas extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera_estadal.tb_propuestas';
    protected $primaryKey = 'id_propuestas';
    public $timestamps = false;

    protected $fillable = [
        'srespuesta1',
        'srespuesta2',
        'srespuesta3',
        'id_entidad_motor',
        'nusuario_creacion',
        'dfecha_creacion',
    ];


    public function entidadMotor()
    {
        return $this->belongsTo(
            EntidadMotor::class,
            'id_entidad_motor',
            'id_entidad_motor'
        );
    }
}
