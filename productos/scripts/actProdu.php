<?php
include(__DIR__ . "/../conexion/conexion.php");
include(__DIR__ . "/../variables.php");

if(!isset($_GET['producto'])){
    echo "No se recibió el producto";
    exit();
}

$producto = $_GET['producto'];

$sql = "SELECT * FROM productos WHERE producto='$producto'";
$resultado = $conexion->query($sql);
$fila = $resultado->fetch_assoc();
?>

<h2>Actualizar datos</h2>

<form action="uptProdu.php" method="get">

<input type="hidden" name="producto_original" value="<?php echo $fila['producto']; ?>">

<input type="text" name="producto" value="<?php echo $fila['producto']; ?>">

<button type="submit">Actualizar</button>

</form>