<?php
// Ajustá usuario y contraseña si es necesario.
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'inmobiliaria';

$conexion = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conexion->connect_error) {
  die('Problemas con la conexión: ' . $conexion->connect_error);
}
$conexion->set_charset('utf8mb4');
