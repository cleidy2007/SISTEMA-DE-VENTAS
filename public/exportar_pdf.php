<?php
require_once '../config/db.php';
require __DIR__ . '/../vendor/autoload.php';

$pdf = new \FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);

// Título
$pdf->Cell(0, 10, utf8_decode('Reporte de Ventas'), 0, 1, 'C');
$pdf->Ln(2);

// Encabezados
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(15, 8, 'ID', 1);
$pdf->Cell(35, 8, 'Fecha', 1);
$pdf->Cell(30, 8, 'Usuario', 1);
$pdf->Cell(25, 8, 'Total (Bs)', 1);
$pdf->Cell(85, 8, 'Productos', 1);
$pdf->Ln();

// Cuerpo de la tabla
$pdf->SetFont('Arial', '', 9);
$ventas = $conn->query("
    SELECT v.id, v.fecha, u.usuario, v.total 
    FROM ventas v 
    JOIN usuarios u ON v.usuario_id = u.id 
    ORDER BY v.fecha DESC
");

while ($row = $ventas->fetch_assoc()) {
    $detalles = $conn->query("SELECT d.producto_id, p.nombre, d.cantidad, d.precio_unitario FROM detalle_ventas d JOIN productos p ON d.producto_id = p.id WHERE d.venta_id = " . intval($row['id']));
    $productos = [];
    while ($prod = $detalles->fetch_assoc()) {
        $nombreCorto = strlen($prod['nombre']) > 15 ? substr($prod['nombre'], 0, 12) . '...' : $prod['nombre'];
        $productos[] = $prod['producto_id'] . ' - ' . $nombreCorto . " (x" . $prod['cantidad'] . ", " . number_format($prod['precio_unitario'], 2) . " Bs)";
    }
    // Si no hay productos, mostrar vacío
    if (empty($productos)) {
        $productosStr = '-';
        $numLineas = 1;
    } else {
        $productosStr = implode("\n", $productos);
        $numLineas = count($productos);
    }
    $altura = max(8, 8 * $numLineas);
    $y = $pdf->GetY();
    $pdf->Cell(15, $altura, $row['id'], 1, 0, 'C');
    $pdf->Cell(35, $altura, $row['fecha'], 1, 0, 'C');
    $pdf->Cell(30, $altura, utf8_decode($row['usuario']), 1, 0, 'C');
    $pdf->Cell(25, $altura, number_format($row['total'], 2), 1, 0, 'C');
    $x = $pdf->GetX();
    $pdf->SetXY($x, $y);
    $pdf->MultiCell(85, 8, utf8_decode($productosStr), 1);
    $pdf->SetXY(10, $y + $altura);
}

// LIMPIAR salida previa antes de Output()
ob_clean();
$pdf->Output('D', 'reporte_ventas.pdf');
exit;
?>
