<?php

namespace App\Models\Minpptrassi\ConstituyenteObrera;

use App\Models\Minpptrassi\Public\Municipio;
use App\Models\Minpptrassi\Rncpt\Motor;
use Illuminate\Database\Eloquent\Model;

class MunicipioMotor extends Model{
    protected $connection = 'bd4';
    protected $table = 'constituyente_obrera_estadal.tb_municipio_motor';
    protected $primaryKey = 'id_municipio_motor';
    public $timestamps = false;


    public function municipio(){
        return $this->hasOne(Municipio::class, 'nmunicipio', 'nmunicipio');
    }

    public function motor(){
        return $this->belongsTo(Motor::class, 'id_motor', 'id');
    }
}
