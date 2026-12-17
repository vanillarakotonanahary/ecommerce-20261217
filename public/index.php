<?php

require __DIR__ . '/../vendor/autoload.php';

// Connexion à la base de données
Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Chargement des modèles
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produit.php';

// Fonction pour afficher une page
function page($vue, $titre, $donnees = [])
{
    // Récupérer toutes les catégories
    $categories = liste_categories();

    // Ajouter les catégories aux données de la page
    $donnees['categories'] = $categories;

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');

    Flight::render('layout', ['titre' => $titre]);
}

Flight::route('/categorie/@id', function ($id) {

    $produits = liste_produits_par_categorie($id);

    page('produits', 'Produits de la catégorie', [
        'produits' => $produits
    ]);

});

// Page d'accueil
Flight::route('/', function () {
    page('home', 'Accueil');
});

// Page de tous les produits
Flight::route('/produits', function () {

    $produits = liste_produits();

    page('produits', 'Nos produits', [
        'produits' => $produits
    ]);

});

// Routes de test
Flight::route('/test-categories', function () {
    echo '<pre>';
    print_r(liste_categories());
    echo '</pre>';
});

Flight::route('/test-produits', function () {
    echo '<pre>';
    print_r(liste_produits());
    echo '</pre>';
});

Flight::route('/produit/@id', function ($id) {

    $produit = trouver_produit($id);

    if (!$produit) {
        Flight::notFound();
        return;
    }

    $similaires = produits_similaires(
        $produit['categorie_id'],
        $produit['id']
    );

    page('details', 'Détail du produit', [
        'produit' => $produit,
        'similaires' => $similaires
    ]);

});
Flight::start();