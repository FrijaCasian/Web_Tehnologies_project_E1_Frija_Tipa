<?php 
// interactiune/culori.php
define ('CULOARE_IMPLICITA', 'cream');

if (isset($_POST['culoare'])) {
    $culoare = $_POST['culoare'];
    // Salvam parametrul '/' pentru ca acest cookie sa fie citit si din radacina (homepage.php)
    setcookie('tema_salvata', $culoare, time() + (60 * 60 * 24 * 30), '/');
    header("Location: culori.php");
    exit;
}

$tema_activa = isset($_COOKIE['tema_salvata']) ? $_COOKIE['tema_salvata'] : CULOARE_IMPLICITA;
?>
<!DOCTYPE html>
<html>
<head>
     <title>Alegere Temă Vizuală</title>
     <link rel="stylesheet" href="../styles.css">
</head>
<body style="background: #fafafa; color: #333; padding: 40px;">
    <div class="container" style="max-width:400px; background:white;">
        <h3>🎨 Selectează Tema Interfeței</h3>
        <p>Opțiunea va fi salvată în siguranță prin Cookie-uri.</p>
        
        <form action="" method="POST">
           <select name="culoare" style="margin-bottom:15px;">
            <?php
               foreach (['cream', 'mint', 'pink', 'lavender', 'dark'] as $cul) {
                  $selected = ($cul === $tema_activa) ? 'selected' : '';
                  echo '<option value="' . $cul . '" '.$selected.'>' . ucfirst($cul) . '</option>';
               }
            ?>
           </select>
           <input type="submit" value="Aplica culoarea pe tot site-ul" />
        </form>
        <br>
        <p><em>Configurație activă pe disc: <strong><?php echo $tema_activa; ?></strong></em></p>
        <hr>
        <a href="../homepage.php">« Înapoi la Dashboard</a>
    </div>
</body>
</html>