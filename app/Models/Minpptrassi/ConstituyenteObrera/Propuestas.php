<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use Illuminate\Database\Eloquent\Model;

class Propuestas extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera.tb_propuestas';
    protected $primaryKey = 'id_propuestas';
    public $timestamps = false;
}
