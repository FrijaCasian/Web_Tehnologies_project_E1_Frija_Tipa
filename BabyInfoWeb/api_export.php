<?php
// api_export.php
session_start();
if (!isset($_SESSION['family_id'])) { die("Neautorizat"); }

require_once 'baze-de-date/bd.php';

$url_reconstruit = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$adresaWeb = parse_url($url_reconstruit);
$parametri = [];
if (isset($adresaWeb['query'])) { parse_str($adresaWeb['query'], $parametri); }

$child_id = isset($parametri['copil']) ? intval($parametri['copil']) : 1;
$format = isset($parametri['format']) ? $parametri['format'] : 'json';

$db = new DataBase_MySQL(); $db->connect();
$db->query("SELECT name FROM children WHERE id = ? AND family_id = ?", [$child_id, $_SESSION['family_id']]);
if(!$db->next_record()) { die("Copilul nu aparține acestei familii."); }

$nume_copil = $db->Record['name'];

$db->query("SELECT title, description FROM timeline_events WHERE child_id = ?", [$child_id]);
$evenimente = []; while($db->next_record()) { $evenimente[] = $db->Record; }

$date_export = ['copil' => $nume_copil, 'evenimente' => $evenimente];

if ($format === 'xml') {
    header('Content-Type: text/xml; charset=utf-8');
    echo '<?xml version="1.0"?><export><copil>'.htmlentities($nume_copil).'</copil><evenimente>';
    foreach($evenimente as $e) {
        echo '<eveniment><titlu>'.htmlentities($e['title']).'</titlu></eveniment>';
    }
    echo '</evenimente></export>';
} else {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($date_export, JSON_PRETTY_PRINT);
}
?>