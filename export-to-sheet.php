<?php
// ===================== CONFIGURATION =====================
$csvFile = 'orders.csv';
$googleScriptURL = "https://script.google.com/macros/s/AKfycbw_zrPHg6jdbWklG_S3h3XOxQKzS0IqMVSMoIduQDa2vTOFgmRQXYRyzKfLtKcRrpNI/exec";

// ===================== LECTURE ET EXPORT =====================
if (!file_exists($csvFile)) {
    die("❌ Le fichier orders.csv n'existe pas.");
}

$rows = array_map('str_getcsv', file($csvFile));
$header = array_shift($rows); // Supprime l'en-tête

echo "<h2 style='color:#ffcc33'>Export vers Google Sheet en cours...</h2>";
echo "<p>Nombre de commandes trouvées : " . count($rows) . "</p>";

$success = 0;

foreach ($rows as $row) {
    if (count($row) < 7) continue;

    $payload = [
        'phone'        => $row[1] ?? '',
        'address'      => $row[2] ?? '',
        'deliveryDate' => $row[3] ?? '',
        'timeSlot'     => $row[4] ?? '',
        'products'     => $row[5] ?? '',
        'total'        => $row[6] ?? ''
    ];

    $ch = curl_init($googleScriptURL);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $result = curl_exec($ch);
    curl_close($ch);

    if (strpos($result, 'OK') !== false || strpos($result, 'success') !== false) {
        $success++;
    }
}

echo "<h3 style='color:green'>✅ Export terminé !</h3>";
echo "<p>$success commandes ont été envoyées vers ton Google Sheet.</p>";
echo '<br><a href="admin-map.html" style="color:#ffcc33; font-size:18px">← Retour à la carte</a>';
?>