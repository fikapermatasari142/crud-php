<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Picqer\Barcode\BarcodeGeneratorSVG;

$text       = isset($_GET['text']) && is_string($_GET['text']) ? $_GET['text'] : '0';
$size       = isset($_GET['size']) ? (int) $_GET['size'] : 15;
$sizefactor = isset($_GET['sizefactor']) ? (float) $_GET['sizefactor'] : 2;

if ($text === '' || strlen($text) > 256) {
    http_response_code(400);
    exit('Parameter text tidak valid');
}

$types = [
    'code128' => 'C128',
    'code39'  => 'C39',
    'ean13'   => 'EAN13',
    'ean8'    => 'EAN8',
    'upca'    => 'UPCA',
    'codabar' => 'CODABAR',
];
$codetype = strtolower($_GET['codetype'] ?? 'code128');
$type = $types[$codetype] ?? 'C128';

$height = (int) max(30, min(300, $size * 3));
$width  = max(1, min(10, $sizefactor));

try {
    $generator = new BarcodeGeneratorSVG();
    header('Content-Type: image/svg+xml');
    header('Cache-Control: public, max-age=86400');
    echo $generator->getBarcode($text, $type, $width, $height);
} catch (Throwable $e) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo $e->getMessage();
}