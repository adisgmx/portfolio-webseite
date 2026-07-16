<?php
include 'config.php';

if ($conn) {
    echo "✅ config.php wurde geladen! Verbindung steht.";
} else {
    echo "❌ config.php wurde nicht geladen!";
}

// Zeige alle Tabellen an
$sql = "SHOW TABLES";
$result = $conn->query($sql);
echo "<br><br>📋 Tabellen in der Datenbank:<br>";
while($row = $result->fetch_array()) {
    echo "- " . $row[0] . "<br>";
}
?>