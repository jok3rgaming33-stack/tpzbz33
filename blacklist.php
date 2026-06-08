<?php
if (!isset($_GET['phone'])) die("Numéro manquant");

$phone = trim($_GET['phone']);
$blacklistFile = 'blacklist.txt';

if ($phone === '') die("Numéro invalide");

file_put_contents($blacklistFile, $phone . "\n", FILE_APPEND | LOCK_EX);

echo "🚫 Numéro $phone ajouté à la liste noire.";
?>