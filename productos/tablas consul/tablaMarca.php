<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

$consulta = "SELECT * FROM marca";
$resultado = $conexion->query($consulta);

$contador = 1;

while($fila = $resultado->fetch_assoc()){
    echo "<tr>";
    echo "<td>".$contador."</td>";
    echo "<td>".$fila['marca']."</td>";
    echo "<td><a href='scripts/actMarca.php?marca=".$fila['marca']."'>Actualizar</a></td>";
    echo "<td><a href='scripts/delMarca.php?marca=".$fila['marca']."'>Eliminar</a></td>";
    echo "</tr>";
    $contador++;
}
?>