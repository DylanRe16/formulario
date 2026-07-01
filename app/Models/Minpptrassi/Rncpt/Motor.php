<?php

namespace App\Models\Minpptrassi\Rncpt;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model{
    protected $connection = 'bd4';
    protected $table = 'rncpt.motor';
    protected $primaryKey = 'id';
    public $timestamps = false;
}
