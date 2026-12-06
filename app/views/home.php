
<section class="hero">
    <div class="container">
        <h1>
            Bienvenue chez<br>
            <span id="typing-title"></span>
        </h1>

        <p>
            Découvrez notre sélection de produits
            et trouvez votre bonheur.
        </p>

        <a href="#produits" class="btn">
            Découvrir nos produits
        </a>
    </div>
</section>

<section id="produits" class="products">
    <div class="container">

        <h2>Nos produits</h2>

        <div class="product-grid">

            <?php if (!empty($products)): ?>

                <?php foreach ($products as $product): ?>

                    <article
                        class="product-card"
                        style="background-color: #ffffff !important; color: #222222 !important;"
                    >

                        <div class="product-image">

                            <?php
                            $images = [
                                1 => 'tshirt.jpg',
                                2 => 'sweat.jpg',
                                3 => 'sac-a-dos.jpg',
                                4 => 'casque.jpg'
                            ];

                            $image = $images[(int) $product['id']] ?? 'default.jpg';
                            ?>

                            <img
                                src="public/assets/images/<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>"
                            >

                        </div>

                        <h3 style="color: #222222 !important; opacity: 1 !important;">
                            <?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>

                        <p style="color: #555555 !important; opacity: 1 !important;">
                            <?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p
                            class="category"
                            style="color: #555555 !important; opacity: 1 !important;"
                        >
                            <?= htmlspecialchars($product['categorie'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p
                            class="price"
                            style="color: #16a34a !important; opacity: 1 !important;"
                        >
                            <?= number_format((float) $product['prix'], 2, ',', ' ') ?> €
                        </p>

                        <form action="index.php?page=add_to_cart" method="POST">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int) $product['id'] ?>"
                            >

                            <button type="submit">
                                Ajouter au panier
                            </button>

                        </form>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p style="color: #222222 !important;">
                    Aucun produit disponible pour le moment.
                </p>

            <?php endif; ?>

        </div>

    </div>
</section>
