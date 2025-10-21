<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db.php';

$id = $_GET['id'];
$sql = "SELECT * FROM productos WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (isset($_POST['editar'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssdii', $nombre, $descripcion, $precio, $stock, $id);
    $stmt->execute();

    header("Location: productos.php");
    exit;
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="edit-form-container">
    <h2>Editar Producto</h2>
    <form method="POST">
        <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>
        <input type="text" name="descripcion" value="<?= $producto['descripcion'] ?>">
        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>
        <input type="number" name="stock" value="<?= $producto['stock'] ?>" required>
        <button type="submit" name="editar">Guardar Cambios</button>
    </form>
    <a href="productos.php">Volver</a>
</div>