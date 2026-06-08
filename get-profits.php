<?php
header('Content-Type: application/json; charset=utf-8');

$archivedFile = 'archive-order.csv';

if (!file_exists($archivedFile)) {
    echo json_encode(['error' => 'archived.csv introuvable']);
    exit;
}

$lines = file($archivedFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$monthly = [];

foreach ($lines as $line) {
    if (empty(trim($line))) continue;
    $cols = str_getcsv($line);           // gère les virgules et guillemets correctement
    $dateStr = $cols[0] ?? '';
    $totalStr = $cols[6] ?? '0';

    // Extraction du mois (format YYYY-MM)
    if (preg_match('/(\d{2})\/(\d{2})\/(\d{4})/', $dateStr, $m)) {
        $key = $m[3] . '-' . $m[2];                    // ex: 2026-04
        $monthName = date('F Y', strtotime($key . '-01')); // nom du mois en français

        if (!isset($monthly[$key])) {
            $monthly[$key] = [
                'name'  => $monthName,
                'count' => 0,
                'total' => 0
            ];
        }
        $monthly[$key]['count']++;
        $monthly[$key]['total'] += floatval($totalStr);
    }
}

// Tri par mois (du plus ancien au plus récent)
ksort($monthly);

echo json_encode([
    'months' => array_values($monthly),
    'grandTotal' => array_sum(array_column($monthly, 'total'))
]);
?>