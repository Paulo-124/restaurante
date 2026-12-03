<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comprobante extends Model
{
    /** @use HasFactory<\Database\Factories\ComprobanteFactory> */
    use HasFactory;

    protected $fillable = [
        'pedido_id',
        'caja_id',
        'tipo',
        'serie',
        'correlativo',
        'cliente_documento',
        'cliente_nombre',
        'subtotal',
        'descuento',
        'igv',
        'total',
        'metodo_pago',
        'estado',
    ];

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    public function caja(): BelongsTo
    {
        return $this->belongsTo(Caja::class);
    }

    public function autorizaciones(): HasMany
    {
        return $this->hasMany(Autorizacion::class);
    }
}