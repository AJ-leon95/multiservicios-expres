<div class="card">
    <br>
    <center><h4>Servicios confirmados</h4></center>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Costo original</th>
                    <th>Costo total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($detalles as $detalle)
                    <tr>
                        <td>{{ $detalle->servicio->nombre_ser }}</td>
                        <td>${{ $detalle->costo_emp }}</td>
                        <td><span class="total-servicio">{{ $detalle->costo_total }}</span></td>
                        <td>
                            <!-- Botón para eliminar -->
                            <form action="{{ route('detalles.eliminar', $detalle->id_det_ord) }}" method="POST">
                                @csrf
                                <input hidden type="number" value="{{ $id_cli }}" class="form-control" name="id_cli" id="id_cli" step="0.01" min="0" />
                                <input  hidden type="number" value="{{ $id_or_pa }}" class="form-control" name="id_or_pa" id="id_or_pa" step="0.01" min="0" />
        
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
    </div>
</div>

<!-- Mostrar total a pagar -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Función para calcular el total
    function calcularTotal() {
        let total = 0;

        // Obtener todos los elementos con la clase 'total-servicio'
        document.querySelectorAll('.total-servicio').forEach(function(elemento) {
            let costoTotal = parseFloat(elemento.textContent.replace('$', '').trim());
            if (!isNaN(costoTotal)) {
                total += costoTotal;
            }
        });

        // Mostrar el total en el elemento con id 'total-a-pagar'
        document.getElementById('total-a-pagar').textContent = total.toFixed(2);
    }

    // Llamar la función para calcular el total cuando la página se carga
    calcularTotal();

    // Agregar un evento al botón de eliminar para recalcular el total después de eliminar un servicio
    const formsEliminar = document.querySelectorAll('form[action^="{{ route('detalles.eliminar', '') }}"]');
    formsEliminar.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            // Esperar que se elimine el servicio y luego recalcular el total
            setTimeout(calcularTotal, 500); // Esperar medio segundo para recalcular después de eliminar
        });
    });
});

</script>