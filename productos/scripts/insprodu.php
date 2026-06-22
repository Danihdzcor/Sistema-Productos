<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(isset($_GET['producto']))
{
    $producto = $_GET['producto'];

    $sql = "INSERT INTO productos (producto) VALUES ('$producto')";

    if($conexion->query($sql))
    {
        echo $correct;
        echo $botonBack;
    }
    else
    {
        echo "Error: " . $conexion->error;
    }
}

?>