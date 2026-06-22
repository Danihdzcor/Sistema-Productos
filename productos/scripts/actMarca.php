<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(!isset($_GET['marca'])){
    echo "No se recibió la marca";
    exit();
}

$marca = $_GET['marca'];

$sql = "SELECT * FROM marca WHERE marca='$marca'";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<h2>Actualizar datos</h2>

<form action="uptMarca.php" method="get">

<input type="hidden" name="marca_original" value="<?php echo $fila['marca']; ?>">

<input type="text" name="marca" value="<?php echo $fila['marca']; ?>">

<button type="submit">Actualizar</button>

</form>