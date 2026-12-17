<?php
function lynik_send_receipt($session, $email) {
    require_once get_template_directory() . '/stripe-pdf-invoice/generate-pdf.php';
    $total = $session->amount_total / 100;
    $tax = ($session->total_details->amount_tax ?? 0) / 100;
    $pdf = generate_invoice_pdf([
        'product' => $session->metadata->product_name ?? 'Kurs',
        'invoice_number' => strtoupper(substr(hash('sha256', $session->id), 0, 16)),
        'einheit' => $total - $tax,
        'netto' => $total - $tax,
        'mwst' => $tax,
        'gesamt' => $total,
    ]);
    if (!$pdf) return false;

    $message = "Vielen Dank für Ihren Kauf!\n\nIhr Konto: {$email}\n";
    $message .= "Passwort festlegen: " . wp_lostpassword_url() . "\n";
    $message .= "Jetzt einloggen: " . wp_login_url();
    return lynik_mail_pdf($email, 'Zugang zu Ihrem Kurs', $message, $pdf, 'rechnung');
}

function lynik_mail_pdf($email, $subject, $message, $pdf, $filename) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    $temp = wp_tempnam($filename . '.pdf');
    if (!$temp) return false;
    $path = $temp . '.pdf';
    try {
        if (!rename($temp, $path) || file_put_contents($path, $pdf) !== strlen($pdf)) return false;
        return wp_mail($email, $subject, $message, [], [$path]);
    } finally {
        if (is_file($temp)) unlink($temp);
        if (is_file($path)) unlink($path);
    }
}
