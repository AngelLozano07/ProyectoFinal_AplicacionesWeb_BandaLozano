<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Productos extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'clave',
        'cantidad',
        'categoria',
        'proveedor_id',
        'imagen',
    ];

    protected $table = 'productos';
}
