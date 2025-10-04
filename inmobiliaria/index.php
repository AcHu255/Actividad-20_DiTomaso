<?php /* Interfaz con filtros y render dinámico */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Viviendas | Listado y filtros</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="./assets/styles.css" />
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1 class="mb-3">Listado de viviendas</h1>
    <p class="text-muted mb-4">Filtrá por tipo, zona, precio, dormitorios y extras. La tabla se actualiza sin recargar la página.</p>

    <form id="filtros" class="card card-body mb-4">
      <div class="row g-3">
        <div class="col-12 col-md-2">
          <label class="form-label">Tipo</label>
          <select name="tipo" class="form-select">
            <option value="">Todos</option>
            <option>Casa</option>
            <option>Departamento</option>
            <option>Dúplex</option>
          </select>
        </div>
        <div class="col-12 col-md-2">
          <label class="form-label">Zona</label>
          <select name="zona" class="form-select">
            <option value="">Todas</option>
            <option>Norte</option>
            <option>Sur</option>
            <option>Centro</option>
            <option>Oeste</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label">Dorm.</label>
          <input type="number" min="0" max="9" name="dormitorios" class="form-control" placeholder="e.g. 3" />
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label">Precio mínimo</label>
          <input type="number" min="0" step="0.01" name="precioMin" class="form-control" placeholder="e.g. 100000" />
        </div>
        <div class="col-6 col-md-3">
          <label class="form-label">Precio máximo</label>
          <input type="number" min="0" step="0.01" name="precioMax" class="form-control" placeholder="e.g. 300000" />
        </div>
      </div>

      <div class="row g-3 mt-2">
        <div class="col-12">
          <label class="form-label me-3">Extras</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="piscina" value="1" id="exPiscina">
            <label class="form-check-label" for="exPiscina">Piscina</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="jardin" value="1" id="exJardin">
            <label class="form-check-label" for="exJardin">Jardín</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="checkbox" name="garage" value="1" id="exGarage">
            <label class="form-check-label" for="exGarage">Garage</label>
          </div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button type="submit" class="btn btn-primary">Aplicar filtros</button>
        <button type="reset" class="btn btn-outline-secondary" id="btnReset">Limpiar</button>
      </div>
    </form>

    <div class="card">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th><th>Tipo</th><th>Zona</th><th>Dirección</th><th>Dorm.</th><th>Precio</th><th>Tamaño</th><th>Extras</th>
            </tr>
          </thead>
          <tbody id="tablaResultados">
            <tr><td colspan="8" class="text-center py-4">Cargando resultados...</td></tr>
          </tbody>
        </table>
      </div>
      <div class="card-footer d-flex justify-content-between align-items-center">
        <div id="infoPaginacion" class="small text-muted">—</div>
        <nav>
          <ul class="pagination mb-0">
            <li class="page-item"><button class="page-link" id="btnPrev" disabled>Anterior</button></li>
            <li class="page-item disabled"><span class="page-link" id="btnPageInfo">Página —</span></li>
            <li class="page-item"><button class="page-link" id="btnNext" disabled>Siguiente</button></li>
          </ul>
        </nav>
      </div>
    </div>
  </div>

  <script src="./assets/script.js"></script>
</body>
</html>
