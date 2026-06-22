<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

$producto = $_GET['producto'];

$eliminar = "DELETE FROM productos WHERE producto='$producto'";

if($conexion->query($eliminar)){
    header("Location: ../producto.php");
}else{
    echo "Error al eliminar";
}

?>