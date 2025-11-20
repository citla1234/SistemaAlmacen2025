<!-- 🔷 MODAL DE CATÁLOGO OME (AZUL LIMPIO #05BEE9) -->
<div class="modal fade" id="modal{{ $id }}" tabindex="-1" aria-labelledby="modal{{ $id }}Label" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content modal-ome">
      <div class="modal-header text-center justify-content-center">
        <h5 class="modal-title fw-bold" id="modal{{ $id }}Label">
          <i class="fa-solid fa-box-open me-2" style="color:#05BEE9"></i> {{ $titulo }}
        </h5>
      </div>

      <div class="modal-body">
        @if($cajas->isEmpty())
          <div class="alert alert-info text-center m-0">
            <i class="fa-solid fa-circle-info me-1"></i> No hay cajas registradas en este catálogo.
          </div>
        @else
          <div class="table-responsive">
            <table class="table align-middle text-center">
              <thead class="table-header-ome">
                <tr>
                  <th>#</th>
                  <th>Descripción</th>
                  <th>Lote</th>
                  <th>Caducidad</th>
                  <th>Cantidad</th>
                  <th>Destino</th>
                </tr>
              </thead>
              <tbody>
                @foreach($cajas as $index => $caja)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $caja->descripcion }}</td>
                    <td>{{ $caja->lote }}</td>
                    <td>{{ $caja->caducidad }}</td>
                    <td>{{ $caja->cantidad }}</td>
                    <td>{{ $caja->destino }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <div class="modal-footer d-flex justify-content-center">
        <button type="button" class="btn btn-ome-close px-4" data-bs-dismiss="modal">
          <i class="fa-solid fa-circle-xmark me-1"></i> Cerrar
        </button>
      </div>
    </div>
  </div>
</div>

<style>
  /* 🎨 MODAL ESTILO OME */
  .modal-ome {
    border-radius: 16px;
    border: 2px solid #05BEE9;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    overflow: hidden;
    transition: var(--trans);
  }

  .modal-ome .modal-header {
    background: #ffffff;
    border-bottom: 3px solid #05BEE9;
    color: var(--secundario);
  }

  .modal-ome .modal-title {
    font-weight: 800;
    color: var(--secundario);
  }

  .modal-ome .modal-body {
    background: #ffffff;
    color: var(--secundario);
  }

  .table-header-ome {
    background-color: #05BEE9;
    color: #fff;
  }

  .modal-ome .modal-footer {
    background: rgba(5,190,233,0.08);
    border-top: none;
  }

  .modal-lg { max-width: 80%; }

  /* 🔘 BOTÓN CERRAR */
  .btn-ome-close {
    background: #05BEE9;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    border: none;
    padding: 10px 24px;
    transition: var(--trans);
    box-shadow: 0 4px 10px rgba(5,190,233,0.3);
  }

  .btn-ome-close:hover {
    background: #04a5cc;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(5,190,233,0.35);
  }

  /* 🌙 MODO OSCURO */
  body.dark .modal-content.modal-ome {
    background: #0b1a3a;
    color: #eaf3ff;
    border: 1px solid rgba(5,190,233,0.5);
  }

  body.dark .modal-ome .modal-header {
    background: #0b1a3a;
    border-bottom: 2px solid #05BEE9;
  }

  body.dark .modal-ome .modal-title {
    color: #fff;
  }

  body.dark .table {
    color: #fff;
  }

  body.dark .table-header-ome {
    background-color: rgba(5,190,233,0.3);
  }

  body.dark .btn-ome-close {
    background: #05BEE9;
    color: #fff;
  }

  body.dark .btn-ome-close:hover {
    background: #04a5cc;
  }

  @media (max-width: 768px) {
    .modal-lg { max-width: 95%; }
  }
</style>
