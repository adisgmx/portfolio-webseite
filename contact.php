<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $nachricht = $_POST['message'];
    
    $sql = "INSERT INTO nachrichten (name, email, nachricht) 
            VALUES ('$name', '$email', '$nachricht')";
    
    if ($conn->query($sql) === TRUE) {
        echo "✅ Nachricht erfolgreich gesendet!";
        echo "<br><a href='index.html'>Zurück zur Startseite</a>";
    } else {
        echo "❌ Fehler: " . $conn->error;
    }
}

$conn->close();
?>