<?php

namespace App\Services;

use App\Models\Transaccion;

class TransaccionService
{
    // Lógica de negocio
     public function generarCodigo(): string
    {
        $ultima = Transaccion::latest('id')->first();

        $numero = $ultima
            ? ((int) str_replace('TRX-', '', $ultima->codigo)) + 1
            : 1;

        return 'TRX-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

}