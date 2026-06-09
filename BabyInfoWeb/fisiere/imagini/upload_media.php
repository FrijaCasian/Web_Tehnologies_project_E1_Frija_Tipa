<?php
// upload_media.php
session_start();
if (!isset($_SESSION['family_id'])) { header('Location: formular.php'); exit; }

require_once 'baze-de-date/bd.php';
$mesaj = "";
$db = new DataBase_MySQL();
$db->connect();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fisier_media'])) {
    $child_id = intval($_POST['child_id']);
    $titlu = trim($_POST['titlu']);
    $descriere = trim($_POST['descriere']);
    $file = $_FILES['fisier_media'];

    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $dest_dir = 'fisiere' . DIRECTORY_SEPARATOR . 'imagini' . DIRECTORY_SEPARATOR;
            $nume_nou = 'baby_' . time() . '_' . uniqid() . '.' . $ext;
            $cale_finala = $dest_dir . $nume_nou;

            if (move_uploaded_file($file['tmp_name'], $cale_finala)) {
                $db->query("INSERT INTO timeline_events (child_id, title, description, event_type, media_path) VALUES (?, ?, ?, 'important', ?)", [$child_id, $titlu, $descriere, $cale_finala]);
                $mesaj = "<p style='color:green;'>Fișier încărcat și salvat în jurnal!</p>";
            } else { $mesaj = "<p style='color:red;'>Eroare la mutarea fișierului.</p>"; }
        } else { $mesaj = "<p style='color:red;'>Format nepermis (doar imagini).</p>"; }
    }
}

$db->query("SELECT id, name FROM children WHERE family_id = ?", [$_SESSION['family_id']]);
$copii = []; while($db->next_record()) { $copii[] = $db->Record; }
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Încarcă Amintiri</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>📸 Încarcă o imagine în jurnal</h2>
        <?php echo $mesaj; ?>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Alege copilul:</label>
                <select name="child_id">
                    <?php foreach($copii as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlentities($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Titlu moment:</label>
                <input type="text" name="titlu" required>
            </div>
            <div class="form-group">
                <label>Descriere:</label>
                <textarea name="descriere"></textarea>
            </div>
            <div class="form-group">
                <label>Fișier:</label>
                <input type="file" name="fisier_media" accept="image/*" required>
            </div>
            <button type="submit">Încarcă pe server</button>
        </form>
        <br><a href="homepage.php">« Înapoi</a>
    </div>
</body>
</html>