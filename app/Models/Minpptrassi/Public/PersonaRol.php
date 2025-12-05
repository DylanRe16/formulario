<?php

namespace App\Models\Minpptrassi\Public;

use Illuminate\Database\Eloquent\Model;

class PersonaRol extends Model{

    protected $connection = 'bd4'; // Especifica la conexión
    protected $table = 'public.personales_rol'; // Especifica el nombre de la tabla
    protected $primaryKey = 'id'; // Asegúrate de que esta sea tu clave primaria si no es 'id'
    public $timestamps = false; // Si no usas timestamps en esta tabla

    public function estado(){
        return $this->belongsTo(Estado::class, 'entidad_id', 'nentidad');
    }
}
// nentidad

// entidad_id