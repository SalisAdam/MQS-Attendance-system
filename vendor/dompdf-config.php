<?php
require_once __DIR__ . '/dompdf/autoload.inc.php';

$baseDir = dirname(__DIR__);
$tmpDir = $baseDir . '/tmp';

if (!is_dir($tmpDir)) {
    @mkdir($tmpDir, 0755, true);
}
if (!is_dir($tmpDir . '/font-cache')) {
    @mkdir($tmpDir . '/font-cache', 0755, true);
}

$options = new Dompdf\Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'Helvetica');
$options->set('tempDir', $tmpDir);
$options->set('fontDir', $tmpDir);
$options->set('fontCache', $tmpDir . '/font-cache');

$dompdf = new Dompdf\Dompdf($options);
