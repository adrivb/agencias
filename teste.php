<?php

require __DIR__ . '/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->setChroot(__DIR__);
$options->setIsRemoteEnabled(true);

$dompdf = new Dompdf($options);

//$dompdf->loadHtml('<b>olá mundo</b>');
$dompdf->loadHtmlFile(__DIR__.'/arquivo.html');

//$dompdf->setPaper('A4','landscape');
$dompdf-> render();

//header('Content-type: application/pdf');
//echo $dompdf->output();
$dompdf->stream('documento-fgtas.pdf');

?>