<?php
require __DIR__ . '/config.php';

// Parámetros de paginación
$registrosPorPagina = 5;
$pagina = isset($_GET['pagina']) ? max((int)$_GET['pagina'], 1) : 1;
$comienzo = ($pagina - 1) * $registrosPorPagina;

// Total de registros para calcular páginas
$totalRes = $conexion->query("SELECT COUNT(*) AS total FROM viviendas");
$total = (int)$totalRes->fetch_assoc()['total'];
$totalPaginas = max((int)ceil($total / $registrosPorPagina), 1);

// Consulta de la página actual
$sql = "SELECT * FROM viviendas ORDER BY id ASC LIMIT ?, ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param('ii', $comienzo, $registrosPorPagina);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Listado de viviendas (fallback)</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />
</head>
<body class="bg-light">
  <div class="container py-4">
    <h1 class="mb-4">Listado de viviendas</h1>
    <table class="table table-striped">
      <thead>
        <tr>
          <th>ID</th><th>Tipo</th><th>Zona</th><th>Dirección</th><th>Dorm.</th><th>Precio</th><th>Tamaño</th><th>Extras</th>
        </tr>
      </thead>
      <tbody>
      <?php while ($reg = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($reg['id']) ?></td>
          <td><?= htmlspecialchars($reg['tipo']) ?></td>
          <td><?= htmlspecialchars($reg['zona']) ?></td>
          <td><?= htmlspecialchars($reg['direccion']) ?></td>
          <td><?= htmlspecialchars($reg['dormitorios']) ?></td>
          <td>$<?= number_format($reg['precio'], 2, ',', '.') ?></td>
          <td><?= htmlspecialchars($reg['tamano']) ?> m²</td>
          <td><?= htmlspecialchars($reg['extras']) ?></td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>

    <nav aria-label="Paginación">
      <ul class="pagination">
        <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
          <a class="page-link" href="?pagina=<?= $pagina - 1 ?>">Anterior</a>
        </li>
        <li class="page-item disabled">
          <span class="page-link">Página <?= $pagina ?> de <?= $totalPaginas ?></span>
        </li>
        <li class="page-item <?= $pagina >= $totalPaginas ? 'disabled' : '' ?>">
          <a class="page-link" href="?pagina=<?= $pagina + 1 ?>">Siguiente</a>
        </li>
      </ul>
    </nav>
  </div>
</body>
</html>
<?php
$stmt->close();
$conexion->close();
