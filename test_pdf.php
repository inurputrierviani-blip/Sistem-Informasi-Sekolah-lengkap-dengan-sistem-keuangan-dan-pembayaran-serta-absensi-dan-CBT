<?php
require_once 'application/libraries/dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$dompdf = new Dompdf();
$html = '<h1 style="color: blue;">Test Dompdf</h1>
         <p>Dompdf berhasil terinstall di PHP ' . phpversion() . '</p>
         <p>Tanggal: ' . date('d-m-Y H:i:s') . '</p>';
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("test.pdf", array("Attachment" => 0));
?>