<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");
//hacer la tabla de Datos
$consulta = "SELECT * FROM productos";
$resultado = $conexion->query("$consulta");

while($fila = $resultado->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$contador."</td>";
                echo "<td>".$fila['producto']."</td>";
                echo "<td><a href='scripts/actProdu.php?producto=".$fila['producto']."'>Actualizar</a></td>";
                echo "<td><a href='scripts/delProdu.php?producto=".$fila['producto']."'>Eliminar</a></td>";
                echo "</tr>";
                $contador ++;
}

?>
