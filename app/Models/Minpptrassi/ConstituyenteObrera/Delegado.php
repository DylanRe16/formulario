<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use Illuminate\Database\Eloquent\Model;

class Delegado extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera_estadal.tb_delegado';
    protected $primaryKey = 'id_delegado';
    public $timestamps = false;


    protected $fillable = [
        'ndocumento',
        'sprimer_nombre',
        'ssegundo_nombre', 
        'sprimer_apellido',
        'ssegundo_apellido',
        'ssexo',
        'dfecha_nacimiento',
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
