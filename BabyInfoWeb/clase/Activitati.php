<?php
// clase/Activitati.php

trait GestiuneMedia {
    public function ataseazaFisier($cale) {
        return "Fișierul media dedicat a fost stocat la: " . $cale;
    }
}

abstract class Activitate {
    protected $id;
    protected $titlu;

    public function __construct($id, $titlu) {
        $this->id = $id;
        $this->titlu = $titlu;
    }

    abstract public function calculeazaDurata();
}

class Somn extends Activitate {
    use GestiuneMedia; // Injectăm trait-ul

    public function calculeazaDurata() {
        return "Calcul durată somn standard: 8 ore.";
    }
}
?>