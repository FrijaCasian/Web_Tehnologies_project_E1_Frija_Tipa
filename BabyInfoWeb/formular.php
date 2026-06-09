<?php
// formular.php
session_start();

// Simulăm autentificarea automată a familiei din baza de date (ID-ul 1)
$_SESSION['family_id'] = 1;
$_SESSION['username'] = 'familia_popescu';

// Redirecționăm instant către panoul principal
header('Location: homepage.php');
exit;
?>