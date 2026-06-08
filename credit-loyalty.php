<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

$phone  = trim($data['phone'] ?? '');
$amount = floatval($data['amount'] ?? 0);

if (empty($phone) || $amount <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Données manquantes']);
    exit;
}

$pointsEarned = floor($amount / 10); // 10€ = 1 point

$loyaltyFile = 'loyalty.csv';

// Création du fichier si inexistant
if (!file_exists($loyaltyFile)) {
    file_put_contents($loyaltyFile, "phone,points\n");
}

$lines = file($loyaltyFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$found = false;
$newLines = [];

foreach ($lines as $line) {
    if (strpos($line, $phone . ',') === 0) {
        $parts = explode(',', $line);
        $currentPoints = (int)$parts[1];
        $parts[1] = $currentPoints + $pointsEarned;
        $newLines[] = implode(',', $parts);
        $found = true;
    } else {
        $newLines[] = $line;
    }
}

if (!$found) {
    $newLines[] = $phone . ',' . $pointsEarned;
}

file_put_contents($loyaltyFile, implode("\n", $newLines) . "\n");

echo json_encode([
    'status' => 'success',
    'pointsAdded' => $pointsEarned,
    'message' => $pointsEarned . ' point(s) crédité(s)'
]);
?>