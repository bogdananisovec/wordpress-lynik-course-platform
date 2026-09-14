<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

function generate_invoice_pdf($data) {
    $templatePath = get_template_directory() . '/stripe-pdf-invoice/template.html';
    if (!file_exists($templatePath)) return false;

    $html = file_get_contents($templatePath);

    $replacements = [
        '{{datum}}' => date('d.m.Y H:i'),
        '{{rechnung_nr}}' => $data['invoice_number'] ?? rand(100, 999),
        '{{produkt}}' => htmlspecialchars($data['product'] ?? 'Kurs', ENT_QUOTES, 'UTF-8'),
        '{{einheit}}' => number_format($data['einheit'] ?? 67.23, 2, ',', '') . ' €',
        '{{netto}}' => number_format($data['netto'] ?? 67.23, 2, ',', '') . ' €',
        '{{mwst}}' => number_format($data['mwst'] ?? 12.77, 2, ',', '') . ' €',
        '{{gesamt}}' => number_format($data['gesamt'] ?? 80.00, 2, ',', '') . ' €',
    ];

    foreach ($replacements as $key => $value) {
        $html = str_replace($key, $value, $html);
    }

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->render();

    return $dompdf->output();
}
