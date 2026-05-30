<!DOCTYPE html>
<html>

<head>
    <title>Transacciones</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        <div class="row mb-4">

            <div class="col-md-4">
                <div class="card text-bg-success">
                    <div class="card-body">
                        <h5>Total ingresos del mes</h5>
                        <h3>
                            Bs {{ number_format($ingresosMes, 2) }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-danger">
                    <div class="card-body">
                        <h5>Total egresos del mes</h5>
                        <h3>
                            Bs {{ number_format($egresosMes, 2) }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-bg-primary">
                    <div class="card-body">
                        <h5>Saldo del mes</h5>
                        <h3>
                            Bs {{ number_format($saldoMes, 2) }}
                        </h3>
                    </div>
                </div>
            </div>

        </div>

    </div>

</body>
{{-- boton --}}
 <div class="mb-3">

    <a
        href="{{ route('transacciones.create') }}"
        class="btn btn-success">

        Nueva Transacción

    </a>

</div>
{{-- transacciones --}}

<table class="table table-striped table-bordered">

    <thead class="table-dark">
        <tr>
            <th>Fecha</th>
            <th>Código</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Monto</th>
            <th>Tipo</th>
            <th>Saldo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

        @foreach($transacciones as $item)

            <tr>

                <td>
                    {{ $item->fecha }}
                </td>

                <td>
                    {{ $item->codigo }}
                </td>

                <td>
                    {{ $item->descripcion }}
                </td>

                <td>
                    {{ $item->categoria->nombre }}
                </td>

                <td>
                    Bs {{ number_format($item->monto,2) }}
                </td>

                <td>

                    @if($item->tipo == 'ingreso')

                        <span class="badge bg-success">
                            Ingreso
                        </span>

                    @else

                        <span class="badge bg-danger">
                            Egreso
                        </span>

                    @endif

                </td>

                <td>
                    Bs {{ number_format($item->saldo,2) }}
                </td>

                <td>

                    <a
                        href="{{ route('transacciones.edit',$item->id) }}"
                        class="btn btn-warning btn-sm">

                        Editar

                    </a>

                    <form
                        action="{{ route('transacciones.destroy',$item->id) }}"
                        method="POST"
                        style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('¿Eliminar registro?')"
                            class="btn btn-danger btn-sm">

                            Eliminar

                        </button>

                    </form>

                </td>

            </tr>

        @endforeach

    </tbody>

</table>

{{-- totales generales --}}
<div class="row mt-4">

    <div class="col-md-4">

        <div class="alert alert-success">

            Total Ingresos:
            <strong>
                Bs {{ number_format($totalIngresos,2) }}
            </strong>

        </div>

    </div>

    <div class="col-md-4">

        <div class="alert alert-danger">

            Total Egresos:
            <strong>
                Bs {{ number_format($totalEgresos,2) }}
            </strong>

        </div>

    </div>

    <div class="col-md-4">

        <div class="alert alert-primary">

            Saldo Neto:
            <strong>
                Bs {{ number_format($totalIngresos - $totalEgresos,2) }}
            </strong>

        </div>

    </div>

</div>
{{-- 2 --}}
<div>
    <form method="GET" action="{{ route('transacciones.index') }}">

    <div class="row mb-3">

        <div class="col-md-3">
            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="Código o descripción"
                value="{{ request('buscar') }}">
        </div>

        <div class="col-md-2">
            <select name="tipo" class="form-select">
                <option value="">Todos</option>
                <option value="ingreso">Ingreso</option>
                <option value="egreso">Egreso</option>
            </select>
        </div>

        <div class="col-md-2">
            <input
                type="date"
                name="desde"
                class="form-control"
                value="{{ request('desde') }}">
        </div>

        <div class="col-md-2">
            <input
                type="date"
                name="hasta"
                class="form-control"
                value="{{ request('hasta') }}">
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">
                Buscar
            </button>
        </div>

    </div>

</form>
</div>

</html>
