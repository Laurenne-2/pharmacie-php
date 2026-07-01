<?php

require "Medicament.php";
require "gestion_stock.php";

$paracetamol = new Medicament("Paracétamol", 100, 20);

diminuerStock($paracetamol, 10);

echo "Stock : " . $paracetamol->quantite;
?>