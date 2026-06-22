<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

$tipoProdu = $_GET['tipoProdu'];

$eliminar = "DELETE FROM tipoProdu WHERE tipoProdu='$tipoProdu'";

if($conexion->query($eliminar)){
    header("Location: ../tipoProducto.php");
}else{
    echo "Error al eliminar";
}

?>