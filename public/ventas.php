<?php
include 'init_session.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once '../config/db.php';

// Eliminar venta
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    // Eliminar detalle_ventas primero
    $stmt = $conn->prepare("DELETE FROM detalle_ventas WHERE venta_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();

    // Eliminar venta
    $stmt = $conn->prepare("DELETE FROM ventas WHERE id = ?");
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        echo "<script>Swal.fire({icon:'success',title:'Venta eliminada',text:'La venta fue eliminada correctamente',confirmButtonText:'Aceptar'});</script>";
    } else {
        echo "<script>Swal.fire({icon:'error',title:'Error',text:'No se pudo eliminar la venta',confirmButtonText:'Aceptar'});</script>";
    }
}

// Procesar venta
if (isset($_POST['vender'])) {
    $productos = $_POST['producto'];
    $cantidades = $_POST['cantidad'];
    $total = 0;
    foreach ($productos as $i => $pid) {
        $sql = "SELECT precio FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $pid);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $precio = floatval($row['precio']);
        $cantidad = intval($cantidades[$i]);
        $total += $precio * $cantidad;
    }
    $sql = "INSERT INTO ventas (usuario_id, total) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('id', $_SESSION['usuario_id'], $total);
    $stmt->execute();
    $venta_id = $conn->insert_id;
    foreach ($productos as $i => $pid) {
        if ($cantidades[$i] > 0) {
            $sql = "SELECT precio FROM productos WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $pid);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $sql = "INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('iiid', $venta_id, $pid, $cantidades[$i], $row['precio']);
            $stmt->execute();
            // Actualizar stock
            $sql = "UPDATE productos SET stock = stock - ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ii', $cantidades[$i], $pid);
            $stmt->execute();
        }
    }
    // Generar recibo
    $recibo = [
        'id' => $venta_id,
        'usuario' => $_SESSION['usuario'],
        'fecha' => date('d/m/Y H:i'),
        'productos' => []
    ];
    foreach ($productos as $i => $pid) {
        if ($cantidades[$i] > 0) {
            $sql = "SELECT nombre, precio FROM productos WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('i', $pid);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $recibo['productos'][] = [
                'nombre' => $row['nombre'],
                'cantidad' => intval($cantidades[$i]),
                'precio' => floatval($row['precio']),
                'subtotal' => floatval($row['precio']) * intval($cantidades[$i])
            ];
        }
    }
    $recibo['total'] = $total;
    $msg = "Venta registrada correctamente.";
}
// Listar productos para venta
$productos = $conn->query("SELECT * FROM productos WHERE stock > 0");

// Mostrar recibo si existe
if (isset($recibo)) {
    echo '<div class="container"><div class="card" style="max-width:420px;margin:18px auto;">';
    echo '<h3>Comprobante de Venta</h3>';
    echo '<div style="margin-bottom:10px;">
        <b>Bazar Kiosko Aqui me quedo Yo</b><br>
        <span>Celular: 110</span><br>
        <span>Dirección: Av. Yo quisiera ser tu heroe #77 B/Boqueron</span><br>
    </div>';
    echo '<p><b>N° Venta:</b> ' . $recibo['id'] . '<br>';
    echo '<b>Vendedor:</b> ' . htmlspecialchars($recibo['usuario']) . '<br>';
    echo '<b>Fecha:</b> ' . $recibo['fecha'] . '<br></p>';
    echo '<table style="width:100%;margin-bottom:10px;"><tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr>';
    foreach ($recibo['productos'] as $prod) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($prod['nombre']) . '</td>';
        echo '<td>' . $prod['cantidad'] . '</td>';
        echo '<td>' . number_format($prod['precio'],2) . ' Bs</td>';
        echo '<td>' . number_format($prod['subtotal'],2) . ' Bs</td>';
        echo '</tr>';
    }
    echo '</table>';
    echo '<b>Total: ' . number_format($recibo['total'],2) . ' Bs</b>';
    $qrData = "Comprobante de Venta\n";
    $qrData .= "Kiosko: Bazar Kiosko Aqui me quedo Yo\n";
    $qrData .= "Celular: 110\n";
    $qrData .= "Dirección: Av. Yo quisiera ser tu heroe #77 B/Boqueron\n";
    $qrData .= "N° Venta: " . $recibo['id'] . "\n";
    $qrData .= "Vendedor: " . $recibo['usuario'] . "\n";
    $qrData .= "Fecha: " . $recibo['fecha'] . "\n";
    foreach ($recibo['productos'] as $prod) {
        $qrData .= "Producto: " . $prod['nombre'] . " | Cant: " . $prod['cantidad'] . " | Precio: " . number_format($prod['precio'],2) . " Bs\n";
    }
    $qrData .= "Total: " . number_format($recibo['total'],2) . " Bs\n";
    echo '<div style="margin:14px 0;text-align:center;">
        <button onclick="imprimirRecibo()" style="background:#1976d2;color:#fff;padding:8px 18px;border:none;border-radius:6px;font-size:16px;cursor:pointer;">Imprimir PDF</button><br><br>';
        echo '<img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . urlencode($qrData) . '" alt="QR Venta" style="margin-top:8px;">';
    echo '</div>';
    echo '</div></div>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ventas</title>
    <link rel="stylesheet" href="../assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h2>Registrar Venta</h2>
        <div class="card">
            <button type="button" onclick="toggleProductos()" style="font-size:18px;">&#9660; Mostrar/Ocultar productos</button>
            <form id="formVenta" method="POST" onsubmit="return prepararVenta();">
                <div id="productosLista" style="display:none; margin-top:10px; max-height:350px; overflow-y:auto; overflow-x:hidden; border:1px solid #b0bec5; padding:8px; background:#f7f9fa; border-radius:8px;">
                <?php $productosArr = [];
                while ($row = $productos->fetch_assoc()):
                    $productosArr[$row['id']] = $row;
                ?>
                    <div data-id="<?= $row['id'] ?>">
                        <label><?= htmlspecialchars($row['nombre']) ?> (Stock: <?= $row['stock'] ?>, Precio: <?= number_format($row['precio'],2) ?> Bs)</label>
                        <input type="hidden" name="producto[]" value="<?= $row['id'] ?>">
                        <input type="number" name="cantidad[]" min="0" max="<?= $row['stock'] ?>" value="0" onchange="actualizarResumen()">
                    </div>
                <?php endwhile; ?>
                </div>
                <h3>Productos seleccionados</h3>
                <div id="resumenVenta" style="border:1px solid #b0bec5; min-height:40px; padding:8px; background:#f7f9fa; margin-bottom:10px; border-radius:8px;"></div>
                <button type="submit" name="vender">Vender</button>
            </form>
        </div>
        <?php if (isset($msg)) {
            echo "<script>Swal.fire({icon: 'success',title: '¡Venta registrada!',text: 'La venta se guardó correctamente',confirmButtonText: 'Aceptar'});</script>";
        } ?>
        <br><a href="index.php">Volver al panel</a>
    </div>
    <script>
    function confirmarEliminacionVenta(id) {
        Swal.fire({
            title: '¿Eliminar venta?',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'ventas.php?eliminar=' + id;
            }
        });
    }

    var productos = <?php echo json_encode($productosArr); ?>;
    function toggleProductos() {
        var lista = document.getElementById('productosLista');
        lista.style.display = (lista.style.display === 'none') ? 'block' : 'none';
    }
    function actualizarResumen() {
        var resumen = document.getElementById('resumenVenta');
        resumen.innerHTML = '';
        var lista = document.getElementById('productosLista');
        var items = lista.querySelectorAll('div[data-id]');
        var total = 0;
        items.forEach(function(item, idx) {
            var id = item.getAttribute('data-id');
            var nombre = productos[id].nombre;
            var precio = parseFloat(productos[id].precio);
            var cantidad = item.querySelector('input[type=number]').value;
            cantidad = parseInt(cantidad);
            if (cantidad > 0) {
                total += precio * cantidad;
                var prodHtml = `<span>${nombre} x ${cantidad} = ${(precio*cantidad).toFixed(2)} Bs <button type='button' onclick='eliminarProducto(${idx})'>Eliminar</button></span><br>`;
                resumen.innerHTML += prodHtml;
            }
        });
        if (total > 0) resumen.innerHTML += `<b>Total: ${total.toFixed(2)} Bs</b>`;
    }
    function eliminarProducto(idx) {
        var lista = document.getElementById('productosLista');
        var items = lista.querySelectorAll('div[data-id]');
        var item = items[idx];
        item.querySelector('input[type=number]').value = 0;
        actualizarResumen();
    }
    function prepararVenta() {
        actualizarResumen();
        var lista = document.getElementById('productosLista');
        var items = lista.querySelectorAll('div[data-id]');
        var alguno = false;
        items.forEach(function(item) {
            if (parseInt(item.querySelector('input[type=number]').value) > 0) alguno = true;
        });
        if (!alguno) {
            Swal.fire({icon: 'warning',title: '¡Atención!',text: 'Seleccione al menos un producto para vender.',confirmButtonText: 'Aceptar'});
            return false;
        }
        return true;
    }
    window.onload = function() { actualizarResumen(); };
    function imprimirRecibo() {
        var contenido = document.querySelector('.card[style*="max-width:420px"]').outerHTML;
        var ventana = window.open('', '', 'height=600,width=400');
        ventana.document.write('<html><head><title>Comprobante de Venta</title>');
        ventana.document.write('<link rel="stylesheet" href="../assets/style.css">');
        ventana.document.write('</head><body>' + contenido + '</body></html>');
        ventana.document.close();
        ventana.print();
    }
    </script>
</body>
</html>

