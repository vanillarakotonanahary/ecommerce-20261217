# To-do list --- TD E-commerce FlightPHP, partie 1

> **Objectif :** transformer le template Hexashop « Atelier éditorial »
> en boutique en ligne dynamique avec FlightPHP et SQLite.\
> **Livrable :** projet fonctionnel, base SQLite, script SQL, dépôt Git
> et `JOURNAL-DE-TRAVAIL-partie1.md`.

## 0. Préparer le projet et le template  XX 4705

### Installation et structure  X 4705

-   [ ] Créer le dossier du projet `ecommerce/`.
-   [ ] Initialiser Composer et installer FlightPHP
    (`composer require flightphp/core`).
-   [ ] Créer les dossiers `public/assets/css/`,
    `public/assets/images/`, `public/uploads/`, `app/views/`,
    `app/models/`, `data/` et `sql/`.
-   [ ] Copier les images de `template/version-A/assets/images/` vers
    `public/assets/images/`.
-   [ ] Vérifier que le point d'entrée `public/index.php` charge
    l'autoload de Composer.
-   [ ] Configurer le chemin des vues FlightPHP.
-   [ ] Configurer la connexion PDO à SQLite (`data/shop.db`).
-   [ ] Créer une première route `/` et démarrer FlightPHP.
-   [ ] Lancer le serveur et vérifier que le site s'ouvre.

### Découper le template  X 4705

-   [ ] Créer `app/views/layout.php`.
-   [ ] Créer `app/views/partials/header.php`.
-   [ ] Créer `app/views/partials/footer.php`.
-   [ ] Créer `app/views/home.php` à partir de `index.html`.
-   [ ] Créer une fonction commune `page($vue, $donnees)` pour afficher
    les pages avec le layout.
-   [ ] Extraire le CSS du template dans `public/assets/css/style.css`.
-   [ ] Reprendre les polices Google Fonts (Fraunces et DM Sans).
-   [ ] Remplacer les chemins relatifs des images et du CSS par des
    chemins commençant par `/`.
-   [ ] Remplacer les liens HTML du template par les futures routes
    FlightPHP.
-   [ ] Vérifier que l'accueil ressemble au template fourni.

## 1. Rendre les catégories dynamiques

### Base de données

-   [ok ] Créer le fichier `sql/schema.sql`.
-   [ok ] Créer la table `categorie` avec `id`, `nom`, `description` et
    `image`.
-   [ok ] Insérer les catégories de départ : Femmes, Hommes et Enfants.
-   [ok ] Créer la base `data/shop.db` à partir du script SQL.
-   [ok ] Vérifier les données avec SQLite.

### Model et affichage

-   [ok ] Créer `app/models/categorie.php`.
-   [ok ] Écrire `liste_categories()` pour récupérer toutes les
    catégories.
-   [ ] Faire en sorte que la fonction `page()` transmette les
    catégories aux pages communes.
-   [ ] Générer les liens de catégories du header avec une boucle
    `foreach`.
-   [ ] Générer la bande verte des catégories sur l'accueil.
-   [ ] Générer les quatre vignettes de catégories sur l'accueil.
-   [ ] Générer la colonne « Boutique » du footer avec une boucle.
-   [ ] Ajouter la catégorie « Accessoires » dans SQLite.
-   [ ] Vérifier qu'Accessoires apparaît sans modifier le code PHP.

## 2. Rendre les produits dynamiques

### Base de données

-   [ok] Ajouter la table `produit` dans `sql/schema.sql`.
-   [ok] Définir les colonnes : `id`, `nom`, `prix`, `description`,
    `photo` et `categorie_id`.
-   [ok] Définir `categorie_id` comme clé étrangère vers `categorie(id)`.
-   [ok] Insérer les 9 produits fournis dans le sujet.
-   [ok] Vérifier les produits et leurs catégories dans SQLite.

### Model

-   [ok] Créer `app/models/produit.php`.
-   [ok] Écrire `tous_les_produits()` pour récupérer tous les produits.
-   [ ] Écrire `produits_par_categorie($idCategorie)`.
-   [ ] Écrire `derniers_produits($idCategorie, $limite)`.
-   [ ] Utiliser des requêtes préparées (`prepare()` et `execute()`)
    pour les paramètres.

### Page de liste des produits

-   [ok] Créer la vue `app/views/produits.php` à partir de
    `products.html`.
-   [ok] Créer la route `/produits`.
-   [] Créer la route `/categorie/@id` avec un identifiant numérique.
-   [ ] Afficher le fil d'Ariane et le titre de la page.
-   [ ] Générer les onglets de catégories depuis la base.
-   [ ] Mettre en évidence la catégorie active.
-   [ ] Afficher les produits sous forme de cartes : photo, nom et prix.
-   [ ] Faire pointer chaque carte vers `/produit/@id`.
-   [ ] Afficher « Aucun produit pour le moment » si une catégorie ne
    contient aucun produit.
-   [ ] Formater les prix avec `number_format($prix, 2, '.', '')`.
-   [ ] Échapper les textes affichés avec `htmlspecialchars()`.

### Nouveautés sur l'accueil

-   [ ] Ajouter une section « Les nouveautés » dans `home.php`.
-   [ ] Afficher un bloc par catégorie.
-   [ ] Afficher les 3 derniers produits de chaque catégorie.
-   [ ] Ajouter un lien « Tout voir » vers `/categorie/@id`.
-   [ ] Rendre les cartes cliquables vers la fiche du produit.
-   [ ] Vérifier l'affichage des nouveautés pour chaque catégorie.

## 3. Créer la fiche produit

### Model

-   [ ] Ajouter `fiche_produit($id)` dans `app/models/produit.php`.
-   [ ] Faire récupérer le produit avec le nom de sa catégorie.
-   [ ] Faire retourner `null` si le produit n'existe pas.
-   [ ] Ajouter `produits_similaires($id, $categorieId, $limite)`.
-   [ ] Exclure le produit actuellement affiché.
-   [ ] Afficher en priorité les produits de la même catégorie.

### Route et vue

-   [ ] Créer la route `/produit/@id` avec un identifiant numérique.
-   [ ] Appeler `Flight::notFound()` si le produit n'existe pas.
-   [ ] Créer `app/views/fiche.php` à partir de `single-product.html`.
-   [ ] Afficher le nom du produit dans le titre de l'onglet.
-   [ ] Afficher le fil d'Ariane et le lien vers la catégorie.
-   [ ] Afficher la photo, le nom, le prix et la description du produit.
-   [ ] Rendre le prix du JavaScript dynamique avec la valeur PHP.
-   [ ] Vérifier que les boutons `−` et `+` modifient la quantité.
-   [ ] Vérifier que le total se recalcule selon la quantité.
-   [ ] Afficher trois produits similaires.
-   [ ] Faire pointer les produits similaires vers leur propre fiche.

## 4. Vérifications finales

-   [ ] Vérifier la page d'accueil `/`.
-   [ ] Vérifier la liste complète `/produits`.
-   [ ] Vérifier le filtre de chaque catégorie `/categorie/@id`.
-   [ ] Vérifier le message lorsqu'une catégorie est vide.
-   [ ] Vérifier une fiche produit `/produit/@id`.
-   [ ] Tester un identifiant de produit inexistant.
-   [ ] Vérifier les liens, les images et les feuilles CSS sur toutes
    les routes.
-   [ ] Vérifier le calcul du total avec plusieurs quantités.
-   [ ] Vérifier que les requêtes utilisant des paramètres sont
    préparées.
-   [ ] Vérifier que les textes affichés sont échappés avec
    `htmlspecialchars()`.
-   [ ] Vérifier que le site reste fidèle au template fourni.

## 5. Git, rendu et journal de travail

-   [ ] Créer ou utiliser le dépôt Git du projet.
-   [ ] Ajouter les fichiers nécessaires au dépôt.
-   [ ] Faire des commits réguliers avec le format
    `[etape-N] description courte`.
-   [ ] Vérifier que chaque membre du binôme utilise son propre compte
    Git.
-   [ ] Créer `JOURNAL-DE-TRAVAIL-partie1.md` à la racine du dépôt.
-   [ ] Compléter l'identification des membres et le lien du dépôt.
-   [ ] Indiquer la répartition des étapes 0 à 3.
-   [ ] Ajouter une entrée chronologique pour chaque séance et chaque
    personne.
-   [ ] Consigner tous les prompts envoyés à une IA, tels quels.
-   [ ] Indiquer l'usage fait des réponses et comment elles ont été
    vérifiées.
-   [ ] Décrire les difficultés rencontrées.
-   [ ] Décrire la contribution de chaque membre.
-   [ ] Répondre aux questions de compréhension et compléter
    l'auto-évaluation.
-   [ ] Vérifier l'historique des contributions avec
    `git shortlog -sne`.
-   [ ] Vérifier que le dépôt contient le code, la base SQLite, le
    script SQL et le journal.

------------------------------------------------------------------------

## Notes de progression

  Étape                       Statut    Date   Remarques
  --------------------------- --------- ------ -----------
  Étape 0 --- Mise en place   À faire          
  Étape 1 --- Catégories      À faire          
  Étape 2 --- Produits        À faire          
  Étape 3 --- Fiche produit   À faire          
  Vérifications finales       À faire          
  Git et journal              À faire          

**Conseil :** avancer dans l'ordre et tester chaque étape avant de
commencer la suivante. Le sujet précise que le code doit pouvoir être
expliqué par les membres du binôme.