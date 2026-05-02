<?php
ob_start();
?>
<body>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <?php
            echo "FECHA EMITIDA: ";
            echo date('d-m-Y');
            ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Sub Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    $i = 1;
                    include 'db_connect.php';
                    $qry = $conn->query("SELECT DISTINCTROW name, qty, price, (qty*price) AS subtotal 
                        FROM order_list o INNER JOIN product_list p ON o.product_id = p.id 
                        ORDER BY name");
                    while($row = $qry->fetch_assoc()):
                        $total += $row['subtotal'];
                    ?>
                    <tr>
                        <td><?php echo $i++ ?></td>
                        <td><?php echo htmlspecialchars($row['name']) ?></td>
                        <td><?php echo $row['qty'] ?></td>
                        <td><?php echo $row['price'] ?></td>
                        <td><?php echo $row['subtotal'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php
            $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
            echo 'Total de ventas del mes de '.$meses[date('n')-1].': '.number_format($total,2).' Bs.<br>';
            ?>
        </div>
    </div>
</div>
</body>
<?php
$html = ob_get_clean();

require_once 'libreria/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$options = $dompdf->getOptions();
$options->set('isRemoteEnabled', true);
$dompdf->setOptions($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("reporte_ventas.pdf", array("Attachment" => false));
