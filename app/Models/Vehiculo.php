<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
     protected $table = 'vehiculos';
    protected $primaryKey = 'id_vehiculo';

    protected $fillable = [
        'marca', 'modelo', 'anio', 'precio', 'descripcion',
        'id_vendedor', 'id_ubicacion', 'estado', 'fecha_publicacion'
    ];

    public function vendedor()
    {
        return $this->belongsTo(Usuario::class, 'id_vendedor', 'id_usuario');
    }

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion', 'id_ubicacion');
    }

    public function imagenes()
    {
        return $this->hasMany(ImagenVehiculo::class, 'id_vehiculo', 'id_vehiculo');
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'id_vehiculo', 'id_vehiculo');
    }

    public function favoritos()
    {
        return $this->hasMany(Favorito::class, 'id_vehiculo', 'id_vehiculo');
    }

    public function resenas()
    {
        return $this->hasMany(Resena::class, 'id_vehiculo', 'id_vehiculo');
    }
}
