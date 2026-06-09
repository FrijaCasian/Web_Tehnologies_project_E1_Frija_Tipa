<?php
// formular_copil.php
session_start();
if (!isset($_SESSION['family_id'])) { header('Location: formular.php'); exit; }

$mesaj = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'baze-de-date/bd.php';
    $nume = trim($_POST['identitate']);
    $data_n = trim($_POST['varsta']);

    if (!empty($nume) && !empty($data_n)) {
        $db = new DataBase_MySQL();
        $db->connect();
        $db->query("INSERT INTO children (family_id, name, birth_date) VALUES (?, ?, ?)", [$_SESSION['family_id'], $nume, $data_n]);
        $mesaj = "<p style='color:green;'>Profilul lui ".htmlentities($nume)." a fost salvat!</p>";
    } else {
        $mesaj = "<p style='color:red;'>Completați toate câmpurile.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Adaugă Copil</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container" style="max-width: 450px;">
        <h2>👶 Adaugă Profil Copil</h2>
        <?php echo $mesaj; ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>Identitate (Nume Prenume):</label>
                <input type="text" name="identitate" required>
            </div>
            <div class="form-group">
                <label>Data Nașterii:</label>
                <input type="date" name="varsta" required>
            </div>
            <button type="submit">Trimite Datele</button>
        </form>
        <br><a href="homepage.php">« Înapoi</a>
    </div>
</body>
</html>