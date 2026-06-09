<?php
// homepage.php
session_start();
if (!isset($_SESSION['family_id'])) {
    header('Location: formular.php');
    exit;
}

// Citim tema vizuală salvată în Cookie (implicit 'cream')
$tema = isset($_COOKIE['tema_salvata']) ? $_COOKIE['tema_salvata'] : 'cream';

$bg_culori = ['cream' => '#fdfbf7', 'mint' => '#f0f9f4', 'pink' => '#fff5f6', 'lavender' => '#f6f5fb', 'dark' => '#2b2d42'];
$tx_culori = ['cream' => '#4a3f35', 'mint' => '#2d4a3e', 'pink' => '#5c3a40', 'lavender' => '#3f3a5c', 'dark' => '#edf2f4'];
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>BabyInfoWeb - Acasă</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body style="--page-background: <?php echo htmlspecialchars($bg_culori[$tema]); ?>; --page-color: <?php echo htmlspecialchars($tx_culori[$tema]); ?>;">
    <div class="container">
        <h1>👶 Panou Central BabyInfoWeb</h1>
        <p>Autentificat ca: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
        <hr>
        <div class="grid">
            <a href="formular_copil.php" class="card">👶 Adaugă Profil Copil</a>
            <a href="upload_media.php" class="card">📸 Încarcă Imagini Jurnal</a>
            <a href="timeline.php" class="card">📊 Vezi Jurnal Cronologic (Timeline)</a>
            <a href="raport.php" class="card">📋 Generează Fișă Macheta (Print)</a>
            <a href="interactiune/culori.php" class="card">🎨 Schimbă Tema Vizuală (Cookie)</a>
            <a href="fisiere/exif.html" class="card">🔍 Analiză Meta-date Foto (EXIF)</a>
            <a href="api_export.php?copil=1&format=json" class="card" target="_blank">🌐 Vezi Export API JSON</a>
        </div>
    </div>
</body>
</html>