<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use App\Models\Minpptrassi\Public\Estado;
use App\Models\Minpptrassi\Rncpt\Motor;
use Illuminate\Database\Eloquent\Model;

class EntidadMotor extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera_estadal.tb_entidad_motor';
    protected $primaryKey = 'id_entidad_motor';
    public $timestamps = false;

    protected $fillable = [
        'nentidad',
        'id_motor',
        'nusuario_creacion',
        'dfecha_creacion',
    ];

    public function estado(){
        return $this->hasOne(Estado::class, 'nentidad', 'nentidad');
    }

    public function motor(){
        return $this->belongsTo(Motor::class, 'id_motor', 'id');
    }

    
     // Una entidad motor tiene muchos delegados
    public function delegados()
    {
        return $this->hasMany(
            Delegado::class,
            'id_entidad_motor',
            'id_entidad_motor'
        );
    }

    // Una entidad motor tiene UNA propuesta
    public function propuesta()
    {
        return $this->hasOne(
            Propuestas::class,
            'id_entidad_motor',
            'id_entidad_motor'
        );
    }
}
