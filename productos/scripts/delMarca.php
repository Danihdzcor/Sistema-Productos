<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

$marca = $_GET['marca'];

$eliminar = "DELETE FROM marca WHERE marca='$marca'";

if($conexion->query($eliminar)){
    header("Location: ../Marca.php");
}else{
    echo "Error al eliminar";
}

?>