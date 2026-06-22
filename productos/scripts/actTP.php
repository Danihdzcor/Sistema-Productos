<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(!isset($_GET['tipoProdu'])){
    echo "No se recibió el tipo de producto";
    exit();
}

$tipoProdu = $_GET['tipoProdu'];

$sql = "SELECT * FROM tipoProdu WHERE tipoProdu='$tipoProdu'";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<h2>Actualizar datos</h2>

<form action="uptTP.php" method="get">

<input type="hidden" name="tipoProdu_original" value="<?php echo $fila['tipoProdu']; ?>">

<input type="text" name="tipoProdu" value="<?php echo $fila['tipoProdu']; ?>">

<button type="submit">Actualizar</button>

</form>