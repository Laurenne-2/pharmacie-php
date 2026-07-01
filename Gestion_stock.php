<?php

function diminuerStock($medicament, $quantite)
{
    $medicament->quantite -= $quantite;
}
function reapprovisionner($medicament, $quantite)
{
    $medicament->quantite += $quantite;
}
echo "Amélioration de la gestion du stock";
function exporterCSV($medicament)
{
    echo $medicament->nom . ";" . $medicament->quantite;
}
?>
