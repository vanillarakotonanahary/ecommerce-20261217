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
                            <a href="/produit/<?= $produit['id'] ?>"
                               style="color:inherit;text-decoration:none;">
                                <?= htmlspecialchars($produit['nom']) ?>
                            </a>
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
