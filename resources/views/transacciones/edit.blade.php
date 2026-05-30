<!DOCTYPE html>
<html>

<head>

    <title>Editar Transacción</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    <div class="container mt-4">

        <h2>Editar Transacción</h2>

        <form action="{{ route('transacciones.update', ['transaccione' => $transaccion->id]) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Código</label>

                <input type="text" class="form-control" value="{{ $transaccion->codigo }}" readonly>

            </div>

            <div class="mb-3">

                <label>Fecha</label>

                <input type="date" class="form-control" value="{{ $transaccion->fecha }}" readonly>

            </div>

            <div class="mb-3">

                <label>Descripción</label>

                <input type="text" name="descripcion" class="form-control"
                    value="{{ old('descripcion', $transaccion->descripcion) }}" required>

            </div>

            <div class="mb-3">

                <label>Monto</label>

                <input type="number" step="0.01" min="0.01" name="monto" class="form-control"
                    value="{{ old('monto', $transaccion->monto) }}" required>

            </div>

            <div class="mb-3">

                <label>Tipo</label>

                <input type="text" class="form-control" value="{{ ucfirst($transaccion->tipo) }}" readonly>

            </div>

            <div class="mb-3">

                <label>Categoría</label>

                <select name="categoria_id" class="form-select">

                    @foreach ($categorias as $categoria)
                        @if ($categoria->tipo == $transaccion->tipo)
                            <option value="{{ $categoria->id }}" @selected($categoria->id == $transaccion->categoria_id)>

                                {{ $categoria->nombre }}

                            </option>
                        @endif
                    @endforeach

                </select>

            </div>

            <button class="btn btn-primary">

                Actualizar

            </button>

            <a href="{{ route('transacciones.index') }}" class="btn btn-secondary">

                Volver

            </a>

        </form>

    </div>

</body>

</html>
