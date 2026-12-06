
<section class="container auth-section order-details-section">

    <h1>Détails de la commande</h1>

    <?php
    $orderId = (int) ($_GET['id'] ?? 0);

    $details = $orderModel->getOrderDetails(
        $orderId,
        (int) $_SESSION['user_id']
    );
    ?>

    <?php if (empty($details)): ?>

        <div class="empty-orders">
            <p>Commande introuvable.</p>

            <a href="index.php?page=orders" class="btn">
                Retour à mes commandes
            </a>
        </div>

    <?php else: ?>

        <?php $total = 0; ?>

        <div class="order-details-grid">

            <?php foreach ($details as $detail): ?>

                <?php
                $subtotal = (float) $detail['prix_unitaire']
                    * (int) $detail['quantite'];

                $total += $subtotal;
                ?>

                <article class="product-card order-detail-card">

                    <h2>
                        <?= htmlspecialchars($detail['produit_nom']) ?>
                    </h2>

                    <div class="order-detail-information">

                        <p>
                            <strong>Prix unitaire :</strong>
                            <?= number_format((float) $detail['prix_unitaire'], 2, ',', ' ') ?> €
                        </p>

                        <p>
                            <strong>Quantité :</strong>
                            <?= (int) $detail['quantite'] ?>
                        </p>

                        <p>
                            <strong>Sous-total :</strong>
                            <?= number_format($subtotal, 2, ',', ' ') ?> €
                        </p>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="order-details-total">
            <h2>
                Total de la commande :
                <?= number_format($total, 2, ',', ' ') ?> €
            </h2>
        </div>

    <?php endif; ?>

    <a href="index.php?page=orders" class="btn order-back-button">
        Retour à mes commandes
    </a>

</section>
