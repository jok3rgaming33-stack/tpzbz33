<?php
header('Content-Type: application/json; charset=utf-8');

$phone = trim($_GET['phone'] ?? '');
if (empty($phone)) {
    echo json_encode(['points' => 0, 'rewards' => []]);
    exit;
}

$loyaltyFile = 'loyalty.csv';
if (!file_exists($loyaltyFile)) {
    echo json_encode(['points' => 0, 'rewards' => []]);
    exit;
}

$lines = file($loyaltyFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$points = 0;

foreach ($lines as $line) {
    if (strpos($line, $phone . ',') === 0) {
        $parts = explode(',', $line);
        $points = (int)$parts[1];
        break;
    }
}

echo json_encode([
    'points' => $points,
    'rewards' => getAvailableRewards($points, $phone)
]);

function getAvailableRewards($points, $phone) {
    $rewards = [];
    if ($points >= 30) $rewards[] = ['id' => 20, 'text' => '-10€ (code unique)', 'points' => 30];
    if ($points >= 50) $rewards[] = ['id' => 40, 'text' => '-20€ (code unique)', 'points' => 50];
    if ($points >= 70) $rewards[] = ['id' => 60, 'text' => 'Cadeau au choix (1G pavé / 2G D / 2 Kamagra / 5 X-TAZE / -30€)', 'points' => 70];
    return $rewards;
}
?>