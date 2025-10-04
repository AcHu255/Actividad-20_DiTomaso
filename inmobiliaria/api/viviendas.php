<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../config.php';

// Params
$pagina = isset($_GET['pagina']) ? max((int)$_GET['pagina'], 1) : 1;
$porPagina = isset($_GET['porPagina']) ? max(min((int)$_GET['porPagina'], 50), 1) : 5;

$tipo = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';
$zona = isset($_GET['zona']) ? trim($_GET['zona']) : '';
$dormitorios = isset($_GET['dormitorios']) ? (int)$_GET['dormitorios'] : 0;
$precioMin = isset($_GET['precioMin']) ? (float)$_GET['precioMin'] : 0;
$precioMax = isset($_GET['precioMax']) ? (float)$_GET['precioMax'] : 0;

$extraPiscina = isset($_GET['piscina']) && $_GET['piscina'] === '1';
$extraJardin  = isset($_GET['jardin']) && $_GET['jardin'] === '1';
$extraGarage  = isset($_GET['garage']) && $_GET['garage'] === '1';

// Construir filtros dinámicos
$wheres = [];
$params = [];
$types  = '';

if ($tipo !== '') { $wheres[] = "tipo = ?"; $params[] = $tipo; $types .= 's'; }
if ($zona !== '') { $wheres[] = "zona = ?"; $params[] = $zona; $types .= 's'; }
if ($dormitorios > 0) { $wheres[] = "dormitorios = ?"; $params[] = $dormitorios; $types .= 'i'; }
if ($precioMin > 0) { $wheres[] = "precio >= ?"; $params[] = $precioMin; $types .= 'd'; }
if ($precioMax > 0) { $wheres[] = "precio <= ?"; $params[] = $precioMax; $types .= 'd'; }

// Extras SET: usar FIND_IN_SET sobre el campo extras (string CSV interno)
$extrasWhere = [];
if ($extraPiscina) { $extrasWhere[] = "FIND_IN_SET('Piscina', extras)"; }
if ($extraJardin)  { $extrasWhere[] = "FIND_IN_SET('Jardín', extras)"; }
if ($extraGarage)  { $extrasWhere[] = "FIND_IN_SET('Garage', extras)"; }
if (!empty($extrasWhere)) {
  $wheres[] = '(' . implode(' AND ', $extrasWhere) . ')';
}

// Where final
$whereSql = !empty($wheres) ? ('WHERE ' . implode(' AND ', $wheres)) : '';

// Total
$countSql = "SELECT COUNT(*) AS total FROM viviendas $whereSql";
$countStmt = $conexion->prepare($countSql);
if (!empty($params)) { $countStmt->bind_param($types, ...$params); }
$countStmt->execute();
$total = (int)$countStmt->get_result()->fetch_assoc()['total'];
$countStmt->close();

$totalPaginas = max((int)ceil($total / $porPagina), 1);
$pagina = min($pagina, $totalPaginas);
$offset = ($pagina - 1) * $porPagina;

// Datos
$dataSql = "SELECT id, tipo, zona, direccion, dormitorios, precio, tamano, extras
            FROM viviendas
            $whereSql
            ORDER BY id ASC
            LIMIT ?, ?";
$dataStmt = $conexion->prepare($dataSql);

$typesData = $types . 'ii';
$paramsData = $params;
$paramsData[] = $offset;
$paramsData[] = $porPagina;

$dataStmt->bind_param($typesData, ...$paramsData);
$dataStmt->execute();
$res = $dataStmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) {
  $rows[] = $r;
}

$dataStmt->close();
$conexion->close();

echo json_encode([
  'pagina' => $pagina,
  'porPagina' => $porPagina,
  'total' => $total,
  'totalPaginas' => $totalPaginas,
  'items' => $rows
], JSON_UNESCAPED_UNICODE);
