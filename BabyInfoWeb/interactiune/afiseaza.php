<?php
// interactiune/afiseaza.php

$nume = isset($_POST['nume']) ? trim($_POST['nume']) : '';
$varsta = isset($_POST['varsta']) ? intval($_POST['varsta']) : -1;

echo "<h3>Rezultat validare date pe server:</h3>";

if (empty($nume)) {
    echo "<p style='color:red;'>Eroare: Identitatea lipsește.</p>";
} else {
    echo "<p>Identitatea introdusă: <strong>" . htmlentities($nume) . "</strong></p>";
}

if ($varsta < 0 || $varsta > 60) {
    echo "<p style='color:red;'>Eroare: Vârsta introdusă pare ciudată pentru un bebeluș.</p>";
} else {
    echo "<p>Vârsta confirmată: " . $varsta . " luni.</p>";
}

echo "<hr><a href='formular.html'>« Înapoi</a>";
?>