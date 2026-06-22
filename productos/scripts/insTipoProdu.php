<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(isset($_GET['tipoProdu']))
{
    $tipoProdu = $_GET['tipoProdu'];

    $sql = "INSERT INTO tipoProdu (tipoProdu) VALUES ('$tipoProdu')";

    if($conexion->query($sql))
    {
        echo $correct;
        echo $botonBackTP;
    }
    else
    {
        echo "Error: " . $conexion->error;
    }
}
?>