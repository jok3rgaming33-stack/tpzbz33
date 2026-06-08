<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$phone = trim($data['phone'] ?? '');
$rewardId = (int)$data['rewardId'];

if (empty($phone)) {
    echo json_encode(['status' => 'error', 'message' => 'Téléphone manquant']);
    exit;
}

// Calcul des points actuels
$loyaltyFile = 'loyalty.csv';
$lines = file($loyaltyFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$newLines = [];
$points = 0;
$found = false;

foreach ($lines as $line) {
    if (strpos($line, $phone . ',') === 0) {
        $parts = explode(',', $line);
        $points = (int)$parts[1];
        $found = true;
    } else {
        $newLines[] = $line;
    }
}

if (!$found || $points < $rewardId) {
    echo json_encode(['status' => 'error', 'message' => 'Points insuffisants']);
    exit;
}

// Déduire les points
$points -= $rewardId;

// Générer un code promo unique
$code = 'FID' . $rewardId . '-' . strtoupper(substr(md5($phone . time()), 0, 8));

$newLines[] = $phone . ',' . $points;
file_put_contents($loyaltyFile, implode("\n", $newLines) . "\n");

echo json_encode([
    'status' => 'success',
    'code' => $code,
    'message' => 'Code généré avec succès !'
]);
?>