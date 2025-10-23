<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class MovimientoInventario extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'movimientos_inventario';

    // Clave primaria
    protected $primaryKey = 'id_movimiento';

    // Sin timestamps automáticos
    public $timestamps = false;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_producto',
        'tipo', // valores: 'venta', 'compra', 'devolucion'
        'cantidad',
        'descripcion',
        'fecha',
    ];

    /**
     * Relación: cada movimiento pertenece a un producto
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }

    /**
     * Mutador: asegurar que el tipo siempre se guarde en minúsculas
     */
    public function setTipoAttribute($value)
    {
        $this->attributes['tipo'] = strtolower($value);
    }

    /**
     * Accesor: formatear la fecha al mostrarla
     */
    public function getFechaFormateadaAttribute()
    {
        return Carbon::parse($this->fecha)->format('d/m/Y H:i');
    }

    /**
     * Método estático para registrar movimientos desde otros lugares del sistema
     */
    public static function registrarMovimiento($productoId, $tipo, $cantidad, $descripcion = null)
    {
        return self::create([
            'id_producto' => $productoId,
            'tipo' => strtolower($tipo),
            'cantidad' => $cantidad,
            'descripcion' => $descripcion ?? ucfirst($tipo) . ' registrada automáticamente.',
            'fecha' => now(),
        ]);
    }
}
