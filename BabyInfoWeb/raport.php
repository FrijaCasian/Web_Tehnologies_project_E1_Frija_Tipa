<?php
// raport.php
require_once 'baze-de-date/bd.php';
require_once 'clase/macheta.php';

session_start();
if (!isset($_SESSION['family_id'])) { header('Location: formular.php'); exit; }

$db = new DataBase_MySQL(); $db->connect();
$db->query("SELECT name, birth_date FROM children WHERE family_id = ? LIMIT 1", [$_SESSION['family_id']]);

if ($db->next_record()) {
    $nume = $db->Record['name']; $data_n = $db->Record['birth_date'];
} else {
    $nume = "Fără copil înregistrat"; $data_n = "-";
}

$generator = new Macheta();
$generator->setVar('NUME', $nume);
$generator->setVar('DATA', $data_n);
$generator->setVar('DATA_RAPORT', date('d-m-Y H:i'));

$sablon = '
<div style="border: 2px dashed #000; padding: 20px; font-family: monospace; max-width: 500px; margin: 40px auto; background: #fff;">
    <h2 style="text-align:center;">FIȘĂ EVOLUȚIE MEDICALĂ</h2>
    <p><strong>Nume Copil:</strong> {NUME}</p>
    <p><strong>Data Nașterii:</strong> {DATA}</p>
    <hr>
    <p style="font-size:0.85em; text-align:center;">Generat de BabyInfoWeb la: {DATA_RAPORT}</p>
    <p style="text-align:center;"><a href="homepage.php" style="font-family:sans-serif;">« Înapoi în Dashboard</a></p>
</div>';

echo $generator->oferaReprez($sablon);
?>