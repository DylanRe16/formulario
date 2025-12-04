<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use Illuminate\Database\Eloquent\Model;

class Delegado extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera.tb_delegado';
    protected $primaryKey = 'id_delegado';
    public $timestamps = false;
}
