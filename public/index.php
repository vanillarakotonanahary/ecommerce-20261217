<?php
require __DIR__ . '/../vendor/autoload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function
($pdo) {
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $titre, $donnees = [])
{
    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('/', function () {
    page('home', 'Accueil');
});
// Route de la page des produits
Flight::route('/produits', function () {
    page('produits', 'Nos produits');
});

// Route de la fiche produit
Flight::route('/fiche', function () {
    page('fiche', 'Détail du produit');
});

Flight::start();