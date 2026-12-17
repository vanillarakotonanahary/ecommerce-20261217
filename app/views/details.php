<style>
    .detail-container {
        max-width: 1280px;
        margin: auto;
        padding: 40px;
    }

    .breadcrumb {
        font-size: 13px;
        color: #6B6358;
        margin-bottom: 35px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(400px, 100%), 1fr));
        gap: 64px;
        align-items: start;
    }

    .detail-image img {
        width: 100%;
        border-radius: 6px;
        object-fit: cover;
    }

    .detail-info {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .detail-info h1 {
        margin: 0;
        font-family: 'Fraunces', Georgia, serif;
        font-size: 60px;
        font-weight: 400;
    }

    .detail-prix {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 36px;
        color: #B4472B;
    }

    .detail-description {
        font-size: 18px;
        color: #4A433A;
        line-height: 1.7;
    }

    .quantite {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .quantite button {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        border: 1.5px solid #1F1B16;
        background: transparent;
        font-size: 22px;
        cursor: pointer;
    }

    #qty {
        font-size: 20px;
        font-weight: bold;
        min-width: 30px;
        text-align: center;
    }

    .btn-panier {
        height: 60px;
        background: #B4472B;
        color: white;
        border: none;
        border-radius: 999px;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
    }

    .similaires {
        margin-top: 100px;
        padding-top: 50px;
        border-top: 1.5px solid #1F1B16;
    }

    .similaires h2 {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 45px;
        font-weight: 400;
    }

    .produits-similaires {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 28px;
    }

    .carte-produit {
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-decoration: none;
        color: #1F1B16;
    }

    .carte-produit img {
        width: 100%;
        aspect-ratio: 370 / 390;
        object-fit: cover;
        border-radius: 6px;
    }

    .carte-infos {
        display: flex;
        justify-content: space-between;
        gap: 10px;
    }

    .carte-infos span:first-child {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 20px;
    }

    @media(max-width: 600px) {
        .detail-container {
            padding: 20px;
        }

        .detail-info h1 {
            font-size: 42px;
        }
    }
</style>


<div class="detail-container">

    <!-- Fil d'Ariane -->
    <div class="breadcrumb">
        <a href="/">Accueil</a>
        /
        <a href="/produits">Produits</a>
        /
        <span><?= htmlspecialchars($produit['nom']) ?></span>
    </div>


    <!-- Détail du produit -->
    <div class="detail-grid">

        <!-- Image -->
        <div class="detail-image">

            <img
                src="/<?= htmlspecialchars($produit['photo']) ?>"
                alt="<?= htmlspecialchars($produit['nom']) ?>"
            >

        </div>


        <!-- Informations -->
        <div class="detail-info">

            <span style="color:#B4472B; font-weight:bold;">
                Notre collection
            </span>

            <h1>
                <?= htmlspecialchars($produit['nom']) ?>
            </h1>

            <div class="detail-prix">
                $<?= number_format($produit['prix'], 2) ?>
            </div>

            <p class="detail-description">
                <?= htmlspecialchars($produit['description']) ?>
            </p>


            <!-- Quantité -->
            <div style="border-top:1.5px solid #1F1B16; padding-top:25px;">

                <p><strong>Quantité</strong></p>

                <div class="quantite">

                    <button type="button" id="dec">−</button>

                    <span id="qty">1</span>

                    <button type="button" id="inc">+</button>

                </div>

            </div>


            <!-- Total -->
            <div style="display:flex; justify-content:space-between; align-items:center;">

                <span>Total</span>

                <strong
                    id="total"
                    style="font-family:'Fraunces'; font-size:30px;"
                >
                    $<?= number_format($produit['prix'], 2) ?>
                </strong>

            </div>


            <button type="button" class="btn-panier">
                Ajouter au panier
            </button>

        </div>

    </div>


    <!-- Produits similaires -->
    <section class="similaires">

        <h2>
            Vous aimerez <em style="color:#B4472B;">aussi.</em>
        </h2>

        <div class="produits-similaires">

            <?php foreach ($similaires as $similaire): ?>

                <a
                    href="/produit/<?= $similaire['id'] ?>"
                    class="carte-produit"
                >

                    <img
                        src="/<?= htmlspecialchars($similaire['photo']) ?>"
                        alt="<?= htmlspecialchars($similaire['nom']) ?>"
                    >

                    <div class="carte-infos">

                        <span>
                            <?= htmlspecialchars($similaire['nom']) ?>
                        </span>

                        <strong>
                            $<?= number_format($similaire['prix'], 2) ?>
                        </strong>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>

    </section>

</div>


<script>

    let q = 1;

    const prix = <?= (float) $produit['prix'] ?>;

    const qty = document.getElementById('qty');
    const total = document.getElementById('total');

    function maj() {

        qty.textContent = q;

        total.textContent = '$' + (prix * q).toFixed(2);

    }

    document.getElementById('dec').addEventListener('click', function() {

        q = Math.max(1, q - 1);

        maj();

    });

    document.getElementById('inc').addEventListener('click', function() {

        q = Math.min(99, q + 1);

        maj();

    });

</script>