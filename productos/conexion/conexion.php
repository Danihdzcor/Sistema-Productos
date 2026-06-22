<?php
$conexion = new mysqli("localhost", "root", "", "productos");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>