
<section class="container auth-section orders-section">

    <h1>Mes commandes</h1>

    <?php
    $orders = $orderModel->getUserOrders(
        (int) $_SESSION['user_id']
    );

    $statuts = [
        'en_attente' => 'En attente',
        'validee' => 'Validée',
        'expediee' => 'Expédiée',
        'livree' => 'Livrée'
    ];
    ?>

    <?php if (empty($orders)): ?>

        <div class="empty-orders">
            <p>Vous n'avez pas encore passé de commande.</p>

            <a href="index.php" class="btn">
                Découvrir les produits
            </a>
        </div>

    <?php else: ?>

        <div class="orders-grid">

            <?php foreach ($orders as $order): ?>

                <article class="product-card order-card">

                    <div class="order-header">
                        <h2>
                            Commande #<?= (int) $order['id'] ?>
                        </h2>

                        <span class="order-status">
                            <?= htmlspecialchars(
                                $statuts[$order['statut']] ?? $order['statut']
                            ) ?>
                        </span>
                    </div>

                    <div class="order-information">

                        <p>
                            <strong>Date :</strong>
                            <?= htmlspecialchars($order['date_commande']) ?>
                        </p>

                        <p>
                            <strong>Total :</strong>
                            <span class="order-total">
                                <?= number_format(
                                    (float) $order['total'],
                                    2,
                                    ',',
                                    ' '
                                ) ?> €
                            </span>
                        </p>

                    </div>

                    <a
                        href="index.php?page=order_details&id=<?= (int) $order['id'] ?>"
                        class="btn"
                    >
                        Voir les détails
                    </a>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>
