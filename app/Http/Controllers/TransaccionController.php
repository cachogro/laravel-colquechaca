<?php

namespace App\Http\Controllers;
use App\Models\Transaccion;
use App\Http\Requests\StoreTransaccionRequest;
use App\Http\Requests\UpdateTransaccionRequest;
use App\Services\TransaccionService;
use App\Models\Categoria;

use Illuminate\Http\Request;

class TransaccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaccion::with('categoria');

        if ($request->filled('buscar')) {
            $query->where(function ($q) use ($request) {
                $q->where('codigo', 'ILIKE', "%{$request->buscar}%")->orWhere('descripcion', 'ILIKE', "%{$request->buscar}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('desde')) {
            $query->whereDate('fecha', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('fecha', '<=', $request->hasta);
        }

        $transacciones = $query->orderBy('fecha')->get();

        // Saldo acumulado
        $saldo = 0;

        foreach ($transacciones as $item) {
            $saldo += $item->tipo === 'ingreso' ? $item->monto : -$item->monto;

            $item->saldo = $saldo;
        }

        // Totales generales
        $totalIngresos = $transacciones->where('tipo', 'ingreso')->sum('monto');

        $totalEgresos = $transacciones->where('tipo', 'egreso')->sum('monto');

        // ===== RESUMEN MENSUAL =====
        $inicioMes = now()->startOfMonth();
        $finMes = now()->endOfMonth();

        $ingresosMes = Transaccion::where('tipo', 'ingreso')
            ->whereBetween('fecha', [$inicioMes, $finMes])
            ->sum('monto');

        $egresosMes = Transaccion::where('tipo', 'egreso')
            ->whereBetween('fecha', [$inicioMes, $finMes])
            ->sum('monto');

        $saldoMes = $ingresosMes - $egresosMes;

        return view('transacciones.index', compact('transacciones', 'totalIngresos', 'totalEgresos', 'ingresosMes', 'egresosMes', 'saldoMes'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaccion $transaccione)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('transacciones.edit', compact('transaccion', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransaccionRequest $request, Transaccion $transaccione)
    {
        $transaccione->update([
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('transacciones.index')->with('success', 'Transacción actualizada');
    }

    /**
     * Remove the specified resource from storage.
     */
  public function destroy(Transaccion $transaccione)
{
    $transaccione->delete();

    return redirect()
        ->route('transacciones.index')
        ->with('success', 'Transacción eliminada');
}
    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('transacciones.create', compact('categorias'));
    }

    public function store(StoreTransaccionRequest $request, TransaccionService $service)
    {
        Transaccion::create([
            'codigo' => $service->generarCodigo(),
            'fecha' => $request->fecha,
            'descripcion' => $request->descripcion,
            'monto' => $request->monto,
            'tipo' => $request->tipo,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('transacciones.index')->with('success', 'Transacción registrada');
    }
}
