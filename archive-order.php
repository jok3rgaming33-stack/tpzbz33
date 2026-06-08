<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$file = 'orders.csv';

if (!file_exists($file)) {
    echo json_encode(['success' => false, 'message' => 'orders.csv introuvable']);
    exit;
}

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (isset($data['clearAll']) && $data['clearAll'] === true) {
    // Vider toute la carte
    $header = $lines[0] ?? '';
    file_put_contents($file, $header . "\n");
    echo json_encode(['success' => true]);
    exit;
}

if (isset($data['lineIndex'])) {
    $lineIndex = (int)$data['lineIndex'];
    
    if ($lineIndex > 0 && $lineIndex < count($lines)) {
        // Supprimer la ligne demandée
        array_splice($lines, $lineIndex, 1);
        file_put_contents($file, implode("\n", $lines) . "\n");
        echo json_encode(['success' => true]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Index invalide']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Aucune action demandée']);
?>