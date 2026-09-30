<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    public $timestamps = false;

    protected $fillable = [
        'id_rol',
        'nombre',
        'correo',
        'contrasenna',
    ];

    protected $hidden = [
        'contrasenna',
    ];

    public function getAuthPasswordName(): string
    {
        return 'contrasenna';
    }
}
