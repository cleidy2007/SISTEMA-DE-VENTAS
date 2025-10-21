<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db.php';

// Agregar producto
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $sql = "INSERT INTO productos (nombre, descripcion, precio, stock) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssdi', $nombre, $descripcion, $precio, $stock);
    if ($stmt->execute()) {
        $mensaje = "Producto agregado correctamente.";
        $tipo = "success";
    } else {
        $mensaje = "Error al agregar el producto.";
        $tipo = "error";
    }
}

// Listar productos
$productos = $conn->query("SELECT * FROM productos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h2>Gestión de Productos</h2>

        <div class="card">
            <form method="POST">
                <input type="text" name="nombre" placeholder="Nombre" required>
                <input type="text" name="descripcion" placeholder="Descripción">
                <input type="number" step="0.01" name="precio" placeholder="Precio (Bs)" required>
                <input type="number" name="stock" placeholder="Stock" required>
                <button type="submit" name="agregar">Agregar</button>
            </form>
        </div>

        <h3>Lista de productos</h3>
        <div class="table-responsive">
            <table>
                <tr>
                    <th>Nombre</th><th>Descripción</th><th>Precio</th><th>Stock</th><th>Acciones</th>
                </tr>
                <?php while ($row = $productos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['descripcion']) ?></td>
                    <td><?= number_format($row['precio'], 2) ?></td>
                    <td><?= $row['stock'] ?></td>
                    <td>
                        <a href="editar_producto.php?id=<?= $row['id'] ?>" class="btn-edit">Editar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
    <br><a href="index.php">Volver al panel</a>
    <script>
</body>
</html>