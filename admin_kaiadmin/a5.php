<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$html = "
    <h2 style='text-align:center;'>Cloud A5 Print</h2>
    <p>This PDF is already in A5 size. When printing, printer defaults to A5.</p>
";

$dompdf->loadHtml($html);
$dompdf->setPaper('A5', 'portrait'); // FIXED A5 SIZE
$dompdf->render();
$dompdf->stream("print_a5.pdf", ["Attachment" => false]);