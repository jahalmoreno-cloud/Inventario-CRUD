<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Productos_Tienda;

class Store extends Model
{
    use HasFactory;
    protected $table = 'stores';
    protected $fillable = [
        'Nombre_Tienda',
        'tipo_tienda',
        'Direccion',
        'Telefono',
        'slug',
        'Email',
        'Estado_Activo',
    ];
    public function getRouteKeyName()
    {
        return 'slug';
    }
    public function productos()
    {
        return $this->hasMany(Productos_Tienda::class, 'store_id');
    }
}