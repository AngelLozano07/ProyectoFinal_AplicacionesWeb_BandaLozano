<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedores extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'nombre',
        'rfc',
        'direccion',
        'email',
    ];

    protected $table = 'proveedores';
}
