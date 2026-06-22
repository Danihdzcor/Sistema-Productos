<?php
include("../conexion/conexion.php");
include("../variables.php");

$tipoProdu = $_GET['tipoProdu'];
$tipoProdu_original = $_GET['tipoProdu_original'];

$sql = "UPDATE tipoProdu
SET tipoProdu='$tipoProdu'
WHERE tipoProdu='$tipoProdu_original'";

if($conexion->query($sql))
{
    echo "Tipo de producto actualizado";
}
else
{
    echo "Error: " . $conexion->error;
}
?>

<a href="../tipoProducto.php"><button type='button'>Regresar</button></a>