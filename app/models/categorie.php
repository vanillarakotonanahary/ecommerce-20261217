<?php

function liste_categories() {
    $db = Flight::db();

    $sql = "SELECT * FROM categorie";

    $resultat = $db->query($sql);

    return $resultat->fetchAll();
}