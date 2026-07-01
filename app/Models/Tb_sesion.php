<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Tb_sesion extends Authenticatable
{
    //
    use Notifiable;
    protected $connection = 'bd4';

    protected $table = 'diagnostico_inspectoria.tb_sesion';
    protected $primaryKey = 'id_sesion';
    public $timestamps = false;

    /**
     * Definir los atributos que se pueden asignar en masa.
     */
    protected $fillable = [
        'unidad_sust_scondreg',
        'sclave',
        'benabled',
        'nusuario_creacion',
        'dfecha_creacio',
    ];
}
