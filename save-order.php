<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || empty($data['phone'])) {
    echo json_encode(["status" => "error", "message" => "Données invalides"]);
    exit;
}

$address = trim($data['address'] ?? '');
$lat = trim($data['lat'] ?? '');
$lng = trim($data['lng'] ?? '');

// Géocodage uniquement pour les livraisons
if ($address !== '' && stripos($address, 'MEET UP') === false && (empty($lat) || empty($lng))) {
    $url = "https://nominatim.openstreetmap.org/search?format=json&q=" . urlencode($address) . "&limit=1";

    $options = [
        "http" => [
            "header" => "User-Agent: LaCastilla33-Server/1.0\r\n"
        ]
    ];

    $context = stream_context_create($options);
    $response = @file_get_contents($url, false, $context);

    if ($response !== false) {
        $json = json_decode($response, true);
        if (isset($json[0]['lat']) && isset($json[0]['lon'])) {
            $lat = $json[0]['lat'];
            $lng = $json[0]['lon'];
        }
    }
}

$line = [
    date('Y-m-d H:i:s'),
    trim($data['phone'] ?? ''),
    $address,
    $lat,
    $lng,
    trim($data['time'] ?? ''),
    trim($data['delivery-date'] ?? ''),
    trim($data['items'] ?? ''),
    trim($data['amount'] ?? '')
];

$file = 'orders.csv';

if (!file_exists($file) || filesize($file) === 0) {
    $fp = fopen($file, 'w');
    fputcsv($fp, ['date', 'phone', 'address', 'lat', 'lng', 'time', 'delivery-date', 'items', 'amount']);
    fclose($fp);
}

$fp = fopen($file, 'a');
fputcsv($fp, $line);
fclose($fp);

echo json_encode([
    "status" => "success",
    "message" => "Commande sauvegardée",
    "lat" => $lat,
    "lng" => $lng
]);
?>