<?php
include("../conexion/conexion.php");
include("../variables.php");
$producto = $_GET['producto'];
$producto_original = $_GET['producto_original'];
$sql = "UPDATE productos 
SET producto='$producto'
WHERE producto='$producto_original'";
if($conexion->query($sql))
{
    echo "Producto actualizado";
}
else
{
    echo "Error: " . $conexion->error;
}
?>

<a href="../producto.php"><button type='button'>Cancelar</button></a>