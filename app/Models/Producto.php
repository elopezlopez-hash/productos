<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'productos';

    // Clave primaria
    protected $primaryKey = 'id_producto';

    // Desactivar timestamps automáticos
    public $timestamps = false;

    // Campos asignables
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio_venta',
        'precio_compra',
        'categoria',
        'cantidad',
        'stock_minimo',
        'ultima_actualizacion',
    ];

    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto', 'id_producto');
    }
}
