<?php
require_once __DIR__ . '/../config/Database.php';

function generarPDFFactura($facturaId, $facturaService, $pedidoService, $sucursalService) {
    // Obtener información de la factura
    $factura = $facturaService->obtenerFacturaPorId($facturaId);
    if (!$factura) {
        die('Factura no encontrada');
    }
    
    // Obtener información del pedido
    $pedido = $pedidoService->obtenerPedidoPorId($factura['PedidoID']);
    
    // Obtener detalles del pedido
    $detalles = $facturaService->obtenerDetallesPedidoParaFactura($factura['PedidoID']);
    
    // Obtener información de la sucursal
    $sucursal = $sucursalService->obtenerSucursalPorId($factura['SucursalID']);
    
    // Configurar headers para PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="Factura_' . $facturaId . '_' . date('Y-m-d') . '.pdf"');
    
    // Generar contenido HTML para convertir a PDF
    $html = generarHTMLFactura($factura, $pedido, $detalles, $sucursal);
    
    // Si tienes una librería de PDF como TCPDF o DomPDF, úsala aquí
    // Por ahora, generaremos un PDF simple usando HTML
    generarPDFSimple($html, $facturaId);
}

function generarHTMLFactura($factura, $pedido, $detalles, $sucursal) {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Factura #<?php echo $factura['FacturaID']; ?></title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
            .company-info { text-align: center; margin-bottom: 20px; }
            .invoice-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
            .client-info, .invoice-details { width: 45%; }
            .products-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
            .products-table th, .products-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            .products-table th { background-color: #f8f9fa; font-weight: bold; }
            .total-section { text-align: right; font-size: 18px; font-weight: bold; }
            .footer { margin-top: 50px; text-align: center; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>🍕 PizzaDelight</h1>
            <h2>FACTURA DE VENTA</h2>
        </div>
        
        <div class="company-info">
            <p><strong><?php echo htmlspecialchars($sucursal['Nombre'] ?? 'Sucursal Principal'); ?></strong></p>
            <p><?php echo htmlspecialchars($sucursal['Direccion'] ?? 'Dirección no disponible'); ?></p>
            <p>Tel: <?php echo htmlspecialchars($sucursal['Telefono'] ?? 'N/A'); ?></p>
        </div>
        
        <div class="invoice-info">
            <div class="client-info">
                <h3>DATOS DEL CLIENTE</h3>
                <p><strong>NIT/Cédula:</strong> <?php 
                    if (is_numeric($factura['Impuestos'])) {
                        echo intval($factura['Impuestos']);
                    } else {
                        echo htmlspecialchars($factura['Impuestos'] ?: 'Consumidor Final');
                    }
                ?></p>
                <p><strong>Fecha:</strong> <?php echo date('d/m/Y', strtotime($factura['FechaFactura'])); ?></p>
                <p><strong>Método de Pago:</strong> <?php echo htmlspecialchars($factura['MetodoPago']); ?></p>
            </div>
            
            <div class="invoice-details">
                <h3>DETALLES DE FACTURA</h3>
                <p><strong>Factura N°:</strong> <?php echo str_pad($factura['FacturaID'], 6, '0', STR_PAD_LEFT); ?></p>
                <p><strong>Pedido N°:</strong> <?php echo $factura['PedidoID']; ?></p>
                <p><strong>Empleado:</strong> <?php echo htmlspecialchars($pedido['EmpleadoNombre'] ?? 'N/A'); ?></p>
            </div>
        </div>
        
        <?php // Descripción comentada temporalmente ya que no existe en la BD
        // if ($factura['Descripcion']): ?>
        <!-- <div style="margin-bottom: 20px;">
            <h3>DESCRIPCIÓN</h3>
            <p><?php // echo nl2br(htmlspecialchars($factura['Descripcion'])); ?></p>
        </div> -->
        <?php // endif; ?>
        
        <h3>PRODUCTOS / SERVICIOS</h3>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $totalGeneral = 0;
                if ($detalles && $detalles->rowCount() > 0): 
                    while ($detalle = $detalles->fetch(PDO::FETCH_ASSOC)): 
                        $subtotal = $detalle['Cantidad'] * $detalle['PrecioUnitario'];
                        $totalGeneral += $subtotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($detalle['MenuNombre'] ?? 'Producto'); ?></td>
                    <td><?php echo $detalle['Cantidad']; ?></td>
                    <td>Q<?php echo number_format($detalle['PrecioUnitario'], 2); ?></td>
                    <td>Q<?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <?php 
                    endwhile;
                else: 
                ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No hay productos registrados</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="total-section">
            <p>SUBTOTAL: Q<?php echo number_format($totalGeneral, 2); ?></p>
            <p>IVA (0%): Q0.00</p>
            <hr>
            <p>TOTAL A PAGAR: Q<?php echo number_format($factura['MontoTotal'], 2); ?></p>
        </div>
        
        <div class="footer">
            <p>¡Gracias por su compra!</p>
            <p>Esta es una factura generada electrónicamente</p>
            <p>Generada el <?php echo date('d/m/Y H:i:s'); ?></p>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

function generarPDFSimple($html, $facturaId) {
    // Método simple usando HTML to PDF
    // En un entorno de producción, usarías una librería como TCPDF, DomPDF o wkhtmltopdf
    
    // Por ahora, vamos a generar un archivo HTML que se puede imprimir como PDF
    $filename = 'Factura_' . $facturaId . '_' . date('Y-m-d_H-i-s') . '.html';
    $filepath = sys_get_temp_dir() . '/' . $filename;
    
    file_put_contents($filepath, $html);
    
    // Configurar headers para descargar como HTML (que se puede imprimir como PDF)
    header('Content-Type: text/html; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    
    readfile($filepath);
    unlink($filepath); // Limpiar archivo temporal
}

// Función alternativa usando una librería de PDF real (comentada para referencia)
/*
function generarPDFConTCPDF($html, $facturaId) {
    require_once('tcpdf/tcpdf.php');
    
    $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
    
    $pdf->SetCreator('PizzaDelight');
    $pdf->SetAuthor('Sistema de Facturación');
    $pdf->SetTitle('Factura #' . $facturaId);
    
    $pdf->SetHeaderData('', 0, 'PizzaDelight', 'Factura de Venta');
    $pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
    $pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
    
    $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    $pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
    $pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
    $pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
    
    $pdf->AddPage();
    $pdf->writeHTML($html, true, false, true, false, '');
    
    $pdf->Output('Factura_' . $facturaId . '.pdf', 'D');
}
*/
?>