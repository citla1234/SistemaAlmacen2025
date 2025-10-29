<div class="modal fade" id="modal{{ $id }}" tabindex="-1" aria-labelledby="modal{{ $id }}Label" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <!-- 🔹 ENCABEZADO -->
      <div class="modal-header position-relative" style="background-color:#f9fbfd; border-bottom:2px solid #05BEE9;">
        <div class="w-100 text-center">
          <h5 class="modal-title fw-bold" id="modal{{ $id }}Label" style="color:#073673; font-size:1.4rem;">
            <i class="fa-solid fa-box-open me-2"></i>{{ $titulo }}
          </h5>
        </div>
        <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>

      <!-- 🔹 CUERPO DEL MODAL -->
      <div class="modal-body" style="background-color:#ffffff;">
        <h5 class="text-center fw-bold mb-4" style="color:#073673;">Detalles del Catálogo</h5>

        <div class="table-responsive" style="max-height:75vh; overflow:auto; padding:10px;">
          <table class="table table-hover align-middle text-center table-bordered shadow-sm">
            <thead style="background:linear-gradient(90deg, #eaf6fb, #d9ecf8); color:#073673; font-weight:700;">
              <tr>
                <th>ID</th>
                <th>Código de Barras</th>
                <th>Descripción</th>
                <th>Lote</th>
                <th>Caducidad</th>
                <th>Cantidad</th>
                <th>Catálogo</th>
                <th>Estado</th>
                <th>Fecha Entrada</th>
                <th>Hora Entrada</th>
                <th>Fecha Salida</th>
                <th>Hora Salida</th>
                <th>Creado</th>
                <th>Actualizado</th>
              </tr>
            </thead>

            <tbody>
              @forelse ($cajas as $caja)
              <tr>
                <td class="fw-semibold text-primary">#{{ $caja->id }}</td>
                <td>{{ $caja->codigo_barras ?? '—' }}</td>
                <td>{{ $caja->descripcion ?? '—' }}</td>
                <td>{{ $caja->lote ?? '—' }}</td>
                <td>{{ $caja->caducidad ?? '—' }}</td>
                <td class="fw-bold">{{ $caja->cantidad }}</td>
                <td>{{ ucfirst($caja->catalogo) }}</td>
                <td>
                  <span class="badge {{ $caja->estado === 'en_almacen' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($caja->estado) }}
                  </span>
                </td>
                <td>{{ $caja->fecha_entrada ?? '—' }}</td>
                <td>{{ $caja->hora_entrada ?? '—' }}</td>
                <td>{{ $caja->fecha_salida ?? '—' }}</td>
                <td>{{ $caja->hora_salida ?? '—' }}</td>
                <td>{{ \Carbon\Carbon::parse($caja->created_at)->format('d/m/Y H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($caja->updated_at)->format('d/m/Y H:i') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="14" class="text-muted fst-italic py-4">No hay registros disponibles en este catálogo.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- 🔹 PAGINACIÓN -->
        <div class="d-flex justify-content-center mt-3">
          {{ $cajas->links('pagination::bootstrap-5') }}
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .table thead th {
    text-align: center;
    vertical-align: middle;
    font-size: 0.95rem;
  }
  .table tbody td {
    vertical-align: middle;
    font-size: 0.9rem;
    color: #0a1a33;
  }
  .table-hover tbody tr:hover {
    background-color: #f4fbff;
    transition: 0.3s;
  }
  .modal-content {
    border-radius: 14px;
    background-color: #fff;
  }
  .modal-header {
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
  }
  .btn-close {
    filter: invert(30%);
    opacity: 0.8;
  }
  .btn-close:hover {
    opacity: 1;
  }
</style>
