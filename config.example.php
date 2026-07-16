<?php
// Bitte in config.php umbenennen und eigene Zugangsdaten eintragen!
$host = "localhost";
$benutzer = "root";      // Standard bei XAMPP
$passwort = "";          // Standard bei XAMPP (leer)
$datenbank = "portfolio_db";

$conn = new mysqli($host, $benutzer, $passwort, $datenbank);

if ($conn->connect_error) {
    die("Verbindung fehlgeschlagen: " . $conn->connect_error);
}
?>