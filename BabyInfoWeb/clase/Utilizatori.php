<?php
// clase/Utilizatori.php

class Parinte {
    public $username;
    protected $email;

    public function __construct($username, $email) {
        $this->username = $username;
        $this->email = $email;
    }

    public function obtineDetalii() {
        return "Părinte: {$this->username}, Email: {$this->email}";
    }
}

// Cod de test pentru Introspecție rulat la cerere în consolă/pagină
if(isset($_GET['inspecteaza'])) {
    header('Content-Type: text/plain');
    $clasa_reflec = new ReflectionClass('Parinte');
    echo "Metodele clasei Parinte descoperite dinamic:\n";
    print_r($clasa_reflec->getMethods());
    exit;
}
?>