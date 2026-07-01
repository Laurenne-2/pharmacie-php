<?php

class Medicament
{
    public $nom;
    public $quantite;
    public $seuil;

    public function __construct($nom, $quantite, $seuil)
    {
        $this->nom = $nom;
        $this->quantite = $quantite;
        $this->seuil = $seuil;
    }
}
?>