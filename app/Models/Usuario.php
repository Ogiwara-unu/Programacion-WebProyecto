<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre', 'email', 'password', 'telefono', 'fecha_registro', 'tipo_usuario'
    ];

    protected $hidden = ['password'];

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class, 'id_vendedor', 'id_usuario');
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_usuario', 'id_usuario');
    }

    public function favoritos()
    {
        return $this->hasMany(Favorito::class, 'id_usuario', 'id_usuario');
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class, 'id_usuario', 'id_usuario');
    }
}
