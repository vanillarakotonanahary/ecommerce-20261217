<?php

function liste_produits() {
    $db = Flight::db();

    $sql = "SELECT * FROM produit";

    $resultat = $db->query($sql);

    return $resultat->fetchAll();
}