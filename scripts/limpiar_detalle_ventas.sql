-- Script para limpiar la tabla detalle_ventas y dejar solo los productos correctos por venta
-- 1. Ver los registros agrupados por venta
SELECT venta_id, GROUP_CONCAT(producto_id) AS productos FROM detalle_ventas GROUP BY venta_id;

-- 2. Eliminar registros duplicados (si existen)
-- Este ejemplo elimina los duplicados dejando solo el registro con menor id
DELETE dv1 FROM detalle_ventas dv1
INNER JOIN detalle_ventas dv2
ON dv1.venta_id = dv2.venta_id AND dv1.producto_id = dv2.producto_id AND dv1.id > dv2.id;

-- 3. Verifica que cada venta tenga solo los productos que realmente se vendieron
-- Si necesitas eliminar productos manualmente:
-- DELETE FROM detalle_ventas WHERE venta_id = X AND producto_id = Y;

-- 4. Haz una venta de prueba y verifica que los productos se vinculen correctamente
