<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    //
        protected $table = 'transacciones';

    protected $fillable = [
        'codigo',
        'fecha',
        'descripcion',
        'monto',
        'tipo',
        'categoria_id'
    ];

    protected $casts = [
        'fecha' => 'date',
        'monto' => 'decimal:2'
    ];

    public function categoria()
    {
           return $this->belongsTo(Categoria::class);
    }


}
