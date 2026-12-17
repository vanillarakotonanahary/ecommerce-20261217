# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | |
| Date du TD |17-12-2026 |
| Dépôt Git (URL) | https://github.com/vanillarakotonanahary/ecommerce-20261217|
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant |https://github.com/vanillarakotonanahary/ecommerce-20261217.git |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |ANDRIANKIRIJA |Zo Noariantsoa |ETU004705 |zonoariantsoa@gmail.com |Noariantsoa zonoariantsoa@gmail.com |
| 2 |RAKOTONANAHARY |Herinirina Vanilla |ETU004655 |vanillarakotonanahary@gmail.com |vanillarakotonanahary vanillarakotonanahary@gmail.com |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | | | | |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base |E2 | |fini | |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil |E2 | |fini | |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires |E2 | |fini | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 17/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu et vignettes de l'accueil en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php`, `app/views/home.php` | `a1b2c3d` | OK |
| 17/12/2026 | 9:50 | 10:30 | ANDRIANKIRIJA Zo Noariantsoa| 0 | instalaltion de FlightPHP, extraction des css, copie des images et creation de .htaccess | `index.php`, `assets/style.css`, `app/views/home.php`,`app/views/partials/header.php`, `app/views/partials/header.php`| 1c1e5b3 | OK|
|17/12/2026|9:30 |11:00 |Vanilla Rakotonanahary |2 |creation et insertion table produit, affichage liste produits avec fonction liste_produits() | models/produit.php, views/produits.php, home.php, sql/schema.sql, | | |
| | | | | | | | | |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 10:00
- **Auteur :** ANDRIANKIRIJA Zo Noariantsoa
- **Outil et modèle :**ChatGPT
- **Étape concernée :** etape 0
- **Objectif visé :** htaccess

**Prompt envoyé :**

```text
comment faire le htaccess
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> ... creer le fichier .htaccess, copier ce code a l'interieur:  RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [QSA,L]

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** comment la réponse a été testée (exécution, comparaison avec la page correspondante de `template/version-A` dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** expliquer en 2 phrases le fonctionnement du code obtenu, avec les mots de l'étudiant

### Prompt n° 2

- **Date et heure :10:00**
- **Auteur : RAKOTONANAHARY Vanilla**
- **Outil et modèle : ChatGPT**
- **Étape concernée : ajout template dans view produits.php**
- **Objectif visé : assembler template/produit.html avec views/produits.php**

**Prompt envoyé :**

```text
Assemble ces deux fichiers en une code
```

**Réponse de l'IA (résumé) :**

> ... ```php
<!-- PAGE PRODUITS -->

<section style="max-width:1280px;margin:0 auto;padding:40px 40px 24px">

    <!-- Fil d'Ariane -->
    <div style="font-size:13px;letter-spacing:.1em;text-transform:uppercase;color:#6B6358;margin-bottom:28px">
        <a href="/">Accueil</a> &nbsp;/&nbsp;
        <span style="color:#1F1B16;font-weight:700">Produits</span>
    </div>

    <!-- Titre -->
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:20px 48px">

        <h1 style="margin:0;font-family:'Fraunces',Georgia,serif;font-weight:400;font-size:92px;line-height:1;letter-spacing:-.03em">
            Tous nos <em style="color:#B4472B">produits.</em>
        </h1>

        <p style="margin:0;max-width:340px;color:#4A433A;font-size:17px">
            Découvrez l'ensemble de nos pièces pour femmes, hommes et enfants.
        </p>

    </div>

    <!-- Filtres -->
    <div style="display:flex;flex-wrap:wrap;gap:10px 32px;margin-top:48px;padding:14px 0;border-top:1.5px solid #1F1B16;border-bottom:1px solid #CFC5B5;font-size:15px;font-weight:500">

        <a href="/produits" style="padding:8px 0;font-weight:700;border-bottom:2px solid #B4472B;color:#B4472B">
            Tout
        </a>

        <a href="/categorie/1" style="padding:8px 0">
            Femmes
        </a>

        <a href="/categorie/2" style="padding:8px 0">
            Hommes
        </a>

        <a href="/categorie/3" style="padding:8px 0">
            Enfants
        </a>

    </div>

</section>


<!-- LISTE DES PRODUITS -->

<section style="max-width:1280px;margin:0 auto;padding:32px 40px 64px">

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:48px 28px">

        <?php if (!empty($produits)): ?>

            <?php foreach ($produits as $produit): ?>

                <a href="#" style="display:flex;flex-direction:column;gap:12px">

                    <!-- Image -->
                    <img
                        src="/<?= htmlspecialchars($produit['photo']) ?>"
                        alt="<?= htmlspecialchars($produit['nom']) ?>"
                        style="width:100%;aspect-ratio:370/390;object-fit:cover;border-radius:6px"
                    >

                    <!-- Nom et prix -->
                    <span style="display:flex;justify-content:space-between;gap:12px;align-items:baseline">

                        <span style="font-family:'Fraunces',Georgia,serif;font-size:24px">
                            <?= htmlspecialchars($produit['nom']) ?>
                        </span>

                        <span style="font-weight:700;white-space:nowrap">
                            <?= number_format($produit['prix'], 2, ',', ' ') ?> Ar
                        </span>

                    </span>

                    <!-- Description -->
                    <span style="color:#6B6358;font-size:14px">
                        <?= htmlspecialchars($produit['description']) ?>
                    </span>

                </a>

            <?php endforeach; ?>

        <?php else: ?>

            <p>Aucun produit disponible pour le moment.</p>

        <?php endif; ?>

    </div>

    <!-- Pagination -->
    <nav aria-label="Pagination" style="display:flex;justify-content:center;gap:12px;margin-top:80px;font-weight:700">

        <a href="#" style="width:48px;height:48px;border-radius:50%;background:#1F1B16;color:#F5EFE6;display:flex;align-items:center;justify-content:center">
            1
        </a>

        <a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">
            2
        </a>

        <a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">
            3
        </a>

        <a href="#" style="width:48px;height:48px;border-radius:50%;border:1.5px solid #1F1B16;display:flex;align-items:center;justify-content:center">
            →
        </a>

    </nav>

</section>
```


**Utilisation de la réponse : copie telle quelle**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :**
- **Fichier(s) et commit concernés : produits.php**
- **Explication personnelle : very amin'ilay template hoe iza no makaiza**

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | | | | |
| 2 |RAKOTONANAHARY Vanilla | 2| telle quelle |ed14d55 |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | | |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 |oui | |
| 1 |oui | |
| 2 |oui | |
| 3 |oui | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
