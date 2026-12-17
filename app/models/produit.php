<?php

function liste_produits() {
    $db = Flight::db();

    $sql = "SELECT * FROM produit";

    $resultat = $db->query($sql);

    return $resultat->fetchAll();
}


function trouver_produit($id) {
    $db = Flight::db();

    $sql = "SELECT * FROM produit WHERE id = ?";

    $stmt = $db->prepare($sql);

    $stmt->execute([$id]);

    return $stmt->fetch();
}

function produits_similaires($categorie_id, $id) {
    $db = Flight::db();

    $sql = "SELECT * FROM produit
            WHERE categorie_id = ?
            AND id != ?
            LIMIT 3";

    $stmt = $db->prepare($sql);
    $stmt->execute([$categorie_id, $id]);

    return $stmt->fetchAll();
}