<!DOCTYPE html>
<html>

<head>
    <title>Nueva Transacción</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">

        <h2>Nueva Transacción</h2>

        <form action="{{ route('transacciones.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Fecha</label>

                <input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}" required>

            </div>

            <div class="mb-3">

                <label>Descripción</label>

                <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion') }}" required>

            </div>

            <div class="mb-3">

                <label>Monto</label>

                <input type="number" step="0.01" min="0.01" name="monto" class="form-control"
                    value="{{ old('monto') }}" required>

            </div>

            <div class="mb-3">

                <label>Tipo</label>

                <select id="tipo" name="tipo" class="form-select" required>

                    <option value="">
                        Seleccione
                    </option>

                    <option value="ingreso">
                        Ingreso
                    </option>

                    <option value="egreso">
                        Egreso
                    </option>

                </select>

            </div>

            <div class="mb-3">

                <label>Categoría</label>

                <select id="categoria" name="categoria_id" class="form-select" required>

                    <option value="">
                        Seleccione
                    </option>

                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" data-tipo="{{ $categoria->tipo }}">

                            {{ $categoria->nombre }}

                        </option>
                    @endforeach

                </select>

            </div>

            <button class="btn btn-success">
                Guardar
            </button>

            <a href="{{ route('transacciones.index') }}" class="btn btn-secondary">

                Volver

            </a>

        </form>

    </div>

    <script>
        const tipo = document.getElementById('tipo');
        const categoria = document.getElementById('categoria');

        tipo.addEventListener('change', function() {

            let valor = this.value;

            [...categoria.options].forEach(opcion => {

                if (opcion.value === '') return;

                opcion.hidden =
                    opcion.dataset.tipo !== valor;

            });

            categoria.value = '';

        });
    </script>

</body>

</html>
