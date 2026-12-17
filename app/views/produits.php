<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/assets/css/style.css"></head>
<body>
    
    <section class="section" id="products">
        <div class="container">

        <div class="section-heading">
            <h2>Nos produits</h2>
            <span>Découvrez notre collection</span>
        </div>

        <div class="row">

            <?php foreach ($produits as $produit): ?>

                <div class="col-lg-4">
                    <div class="item">

                        <div class="thumb">
                            <img src="<?= htmlspecialchars($produit['photo']) ?>"
                                 alt="<?= htmlspecialchars($produit['nom']) ?>">
                        </div>

                        <div class="down-content">
                            <h4><?= htmlspecialchars($produit['nom']) ?></h4>

                            <span>
                                <?= number_format($produit['prix'], 2, ',', ' ') ?> Ar
                            </span>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>
</body>
</html>
