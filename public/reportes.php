<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db.php';

// Reporte de ventas
$ventas = $conn->query("SELECT v.id, v.fecha, u.usuario, v.total FROM ventas v JOIN usuarios u ON v.usuario_id = u.id ORDER BY v.fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background: #f4f6f8;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 900px;
        margin: 30px auto;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 24px;
    }
    h2 {
        text-align: center;
        color: #2d3e50;
        margin-bottom: 18px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 18px;
        background: #fff;
    }
    th, td {
        padding: 10px 6px;
        border: 1px solid #e0e0e0;
        text-align: left;
        font-size: 15px;
    }
    th {
        background: #2d3e50;
        color: #fff;
        font-weight: 600;
    }
    tr:nth-child(even) {
        background: #f7f7f7;
    }
    button {
        background: #1976d2;
        color: #fff;
        border: none;
        border-radius: 5px;
        padding: 8px 18px;
        font-size: 15px;
        cursor: pointer;
        margin-bottom: 10px;
        transition: background 0.2s;
    }
    button:hover {
        background: #1565c0;
    }
    a {
        color: #1976d2;
        text-decoration: none;
        font-weight: 500;
    }
    @media (max-width: 700px) {
        .container {
            padding: 8px;
        }
        table, th, td {
            font-size: 13px;
        }
        th, td {
            padding: 7px 3px;
        }
    }
    @media (max-width: 500px) {
        .container {
            padding: 2px;
        }
        table, th, td {
            font-size: 11px;
        }
        th, td {
            padding: 4px 2px;
        }
        h2 {
            font-size: 18px;
        }
    }
    </style>
</head>
<body>
    <div class="container">
        <h2>Reporte de Ventas</h2>
        <form action="exportar_pdf.php" method="post" style="display:inline;">
            <button type="submit">Exportar PDF</button>
        </form>
        <table>
            <tr><th>ID</th><th>Fecha</th><th>Usuario</th><th>Total (Bs)</th><th>Productos</th></tr>
            <?php while ($row = $ventas->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['fecha'] ?></td>
                <td><?= htmlspecialchars($row['usuario']) ?></td>
                <td><?= number_format($row['total'],2) ?></td>
                <td style="word-break:break-word;">
                    <?php
                    $detalles = $conn->query("SELECT d.producto_id, p.nombre, d.cantidad, d.precio_unitario FROM detalle_ventas d JOIN productos p ON d.producto_id = p.id WHERE d.venta_id = " . intval($row['id']));
                    $productos = [];
                    while ($prod = $detalles->fetch_assoc()) {
                        $nombreCorto = strlen($prod['nombre']) > 15 ? substr($prod['nombre'],0,12).'...' : $prod['nombre'];
                        $productos[] = $prod['producto_id'] . ' - ' . htmlspecialchars($nombreCorto) . " (x" . $prod['cantidad'] . ", " . number_format($prod['precio_unitario'],2) . " Bs)";
                    }
                    echo implode(', ', $productos);
                    ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php if (isset($msg)) {
            echo "<script>Swal.fire({icon: 'success',title: '¡Acción exitosa!',text: '$msg',confirmButtonText: 'Aceptar'});</script>";
        } ?>
        <br><a href="index.php">Volver al panel</a>
    </div>
</body>
</html>
