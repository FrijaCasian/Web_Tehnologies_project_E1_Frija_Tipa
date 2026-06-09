<?php
// fisiere/exif.php
define('IMGDIR', '.' . DIRECTORY_SEPARATOR . 'imagini' . DIRECTORY_SEPARATOR);

try {
    if (!is_dir(IMGDIR)) {
        @mkdir(IMGDIR, 0755, true);
    }
    
    if (FALSE === isset($_FILES['img']['error']) || is_array($_FILES['img']['error'])) {
        throw new RuntimeException('Upload: parametri eronati.');
    }
    
    if ($_FILES['img']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Eroare la transferul fișierului.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    if (FALSE === $ext = array_search($finfo->file($_FILES['img']['tmp_name']),
        [ 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg' ], true)) {
        throw new RuntimeException('Se acceptă doar fotografii JPG/JPEG cu date EXIF.');
    }

    $numeImg = sprintf('%s.%s', sha1_file($_FILES['img']['tmp_name']), $ext);
    if (FALSE === @move_uploaded_file ($_FILES['img']['tmp_name'], IMGDIR . $numeImg)) {
        throw new RuntimeException('Eroare la salvarea pe disc.');
    }

    $exif = @exif_read_data(IMGDIR . $numeImg, 0, TRUE);    
    if (FALSE === $exif) {            
        throw new RuntimeException('Imaginea nu conține meta-date EXIF native camerei.'); 
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="info-exif.csv"');

    echo "Sectiune,Info,Valoare\n"; 
    foreach ($exif as $info => $sectiune) {
        foreach ($sectiune as $nume => $val) {
            if (is_array($val)) { 
                echo "$info,$nume,'" . implode(':', $val) . "'\n";
            } else {
                $val_curat = str_replace(["\n", "\r", ","], " ", $val);
                echo "$info,$nume,'$val_curat'\n";  
            }
        }
    }
} catch (Exception $e) {    
    header('Content-Type: text/html; charset=utf-8');
    echo "<div style='color:red; font-family:sans-serif; padding:20px;'><strong>Eroare:</strong> " . $e->getMessage() . "<br><br><a href='exif.html'>Înapoi</a></div>";
}
?>