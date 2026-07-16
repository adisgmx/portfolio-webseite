<?php
/** @var mysqli $conn */
include 'config.php';

// Passwort-Schutz
$passwort = "admin123"; // Ändere das Passwort!

if (!isset($_GET['pw']) || $_GET['pw'] != $passwort) {
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Zugang verweigert</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                background: #f4f7f6;
                margin: 0;
            }
            .container {
                background: white;
                padding: 40px;
                border-radius: 10px;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                text-align: center;
                max-width: 500px;
            }
            h1 { color: #e74c3c; }
            code {
                background: #f4f4f4;
                padding: 10px 15px;
                border-radius: 5px;
                display: inline-block;
                margin: 10px 0;
                font-size: 1.1rem;
            }
            .hint {
                color: #666;
                font-size: 0.9rem;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>🔒 Zugang verweigert!</h1>
            <p>Bitte gib das Passwort ein:</p>
            <code>?pw=admin123</code>
            <p class='hint'>Beispiel: admin.php?pw=admin123</p>
        </div>
    </body>
    </html>
    ");
}

// Lösch-Funktionen MÜSSEN VOR der Abfrage kommen!
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $sql = "DELETE FROM nachrichten WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?pw=admin123&deleted=1");
        exit();
    }
}

if (isset($_GET['delete_all'])) {
    $sql = "DELETE FROM nachrichten";
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php?pw=admin123&deleted_all=1");
        exit();
    }
}

// Jetzt erst die Daten abfragen (NACH den Lösch-Operationen!)
$sql = "SELECT * FROM nachrichten ORDER BY erstellt_am DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Nachrichten</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f4f7f6;
        }
        h1 {
            color: #1a252f;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        .back {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .back:hover {
            background: #2980b9;
            transform: scale(1.05);
        }
        .delete-btn {
            display: inline-block;
            padding: 10px 20px;
            background: #e74c3c;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .delete-btn:hover {
            background: #c0392b;
            transform: scale(1.05);
        }
        .success-msg {
            background: #27ae60;
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: <?php echo (isset($_GET['deleted']) || isset($_GET['deleted_all'])) ? 'block' : 'none'; ?>;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #1a252f;
            color: white;
            font-weight: 600;
        }
        tr:hover {
            background: #f5f5f5;
        }
        .empty {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1rem;
        }
        .count {
            background: #3498db;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 1.2rem;
        }
        .message-text {
            max-width: 300px;
            word-wrap: break-word;
        }
        .delete-link {
            color: #e74c3c;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .delete-link:hover {
            color: #c0392b;
            text-decoration: underline;
        }
        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        @media (max-width: 768px) {
            table {
                font-size: 0.9rem;
            }
            th, td {
                padding: 10px;
            }
            .message-text {
                max-width: 150px;
            }
            .header {
                flex-direction: column;
                align-items: stretch;
            }
            .back, .delete-btn {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📩 Eingegangene Nachrichten <span class="count"><?php echo $result->num_rows; ?></span></h1>
        <div class="actions">
            <a href="index.html" class="back">← Zurück zur Webseite</a>
            <?php if ($result->num_rows > 0) { ?>
                <a href="admin.php?pw=admin123&delete_all=1" class="delete-btn" onclick="return confirm('⚠️ Alle Nachrichten wirklich löschen?')">🗑️ Alle löschen</a>
            <?php } ?>
        </div>
    </div>

    <?php if (isset($_GET['deleted'])) { ?>
        <div class="success-msg">✅ Nachricht erfolgreich gelöscht!</div>
    <?php } ?>
    <?php if (isset($_GET['deleted_all'])) { ?>
        <div class="success-msg">✅ Alle Nachrichten wurden gelöscht!</div>
    <?php } ?>
    
    <table>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>E-Mail</th>
            <th>Nachricht</th>
            <th>Datum</th>
            <th>Aktion</th>
        </tr>
        
        <?php
        if ($result->num_rows > 0) {
            $counter = 1;
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $counter . "</td>";
                echo "<td><strong>" . htmlspecialchars($row['name']) . "</strong></td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td class='message-text'>" . htmlspecialchars($row['nachricht']) . "</td>";
                echo "<td>" . date('d.m.Y H:i', strtotime($row['erstellt_am'])) . "</td>";
                echo "<td><a href='admin.php?pw=admin123&delete_id=" . $row['id'] . "' class='delete-link' onclick='return confirm(\"Diese Nachricht wirklich löschen?\")'>❌ Löschen</a></td>";
                echo "</tr>";
                $counter++;
            }
        } else {
            echo "<tr><td colspan='6' class='empty'>📭 Noch keine Nachrichten vorhanden.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>