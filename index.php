<?php

require "Medicament.php";
require "Gestion_stock.php";

$paracetamol = new Medicament("Paracétamol", 100, 20);

reapprovisionner($paracetamol, 30);

echo "Stock : " . $paracetamol->quantite;
?>