<?php
// timeline.php
session_start();
if (!isset($_SESSION['family_id'])) { header('Location: formular.php'); exit; }

require_once 'baze-de-date/bd.php';
$db = new DataBase_MySQL();
$db->connect();

$db->query("SELECT te.*, c.name as nume_copil FROM timeline_events te JOIN children c ON te.child_id = c.id WHERE c.family_id = ? ORDER BY te.event_date DESC", [$_SESSION['family_id']]);
$evenimente = []; while($db->next_record()) { $evenimente[] = $db->Record; }
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Timeline</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .box-ev { background: white; padding: 20px; border-radius: 8px; margin-bottom: 15px; border-left: 5px solid #007bff; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        img { max-width: 100%; border-radius: 6px; margin-top: 10px; display:block; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <h2>📊 Jurnalul Cronologic al Copilului</h2>
        <a href="homepage.php">« Înapoi la Panou</a><br><br>
        
        <?php foreach($evenimente as $ev): ?>
            <div class="box-ev">
                <h3><?php echo htmlentities($ev['title']); ?> (👶 <?php echo htmlentities($ev['nume_copil']); ?>)</h3>
                <p><?php echo htmlentities($ev['description']); ?></p>
                <?php if(!empty($ev['media_path']) && file_exists($ev['media_path'])): ?>
                    <img src="<?php echo htmlspecialchars($ev['media_path']); ?>">
                <?php endif; ?>
                <small style="color:#777; display:block; margin-top:10px;">📅 Efectuat la: <?php echo $ev['event_date']; ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>