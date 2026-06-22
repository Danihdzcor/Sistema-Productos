<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

$consulta = "SELECT * FROM tipoProdu";
$resultado = $conexion->query($consulta);

$contador = 1;

while($fila = $resultado->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$contador."</td>";
    echo "<td>".$fila['tipoProdu']."</td>";
    echo "<td><a href='scripts/actTP.php?tipoProdu=".$fila['tipoProdu']."'>Actualizar</a></td>";
    echo "<td><a href='scripts/delTP.php?tipoProdu=".$fila['tipoProdu']."'>Eliminar</a></td>";
    echo "</tr>";
    $contador++;
}
?>