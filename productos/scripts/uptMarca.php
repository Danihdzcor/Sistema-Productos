<?php
include("../conexion/conexion.php");
include("../variables.php");
$marca = $_GET['marca'];
$marca_original = $_GET['marca_original'];
$sql = "UPDATE marca
SET marca='$marca'
WHERE marca='$marca_original'";
if($conexion->query($sql))
{
    echo "marca actualizado";
}
else
{
    echo "Error: " . $conexion->error;
}
?>

<a href="../marca.php"><button type='button'>Regresar</button></a>