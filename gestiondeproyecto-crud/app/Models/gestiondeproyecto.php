<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class gestiondeproyecto extends Model
{
    use HasFactory;
    protected $fillable=[
        'nombre_proyecto',
        'presupuesto',
        'estado',
    ];
}
