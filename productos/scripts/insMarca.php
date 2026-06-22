<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(isset($_GET['marca']))
{
    $marca = $_GET['marca'];

    $sql = "INSERT INTO marca (marca) VALUES ('$marca')";

    if($conexion->query($sql))
    {
        echo $correct;
        echo $botonBackM;
    }
    else
    {
        echo $incorrect;
    }
}
?>