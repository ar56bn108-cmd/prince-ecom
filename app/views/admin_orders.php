
<section class="container auth-section">

    <h1>Administration des commandes</h1>

    <?php
    $sql = "
        SELECT
            commandes.*,
            utilisateurs.nom,
            utilisateurs.prenom
        FROM commandes
        INNER JOIN utilisateurs
            ON commandes.utilisateur_id = utilisateurs.id
        ORDER BY commandes.date_commande DESC
    ";

    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll();

    $statuts = [
        'en_attente' => 'En attente',
        'validee' => 'Validée',
        'expediee' => 'Expédiée',
        'livree' => 'Livrée'
    ];
    ?>

    <?php if (empty($orders)): ?>

        <p>Aucune commande enregistrée.</p>

    <?php else: ?>

        <?php foreach ($orders as $order): ?>

            <div class="product-card">

                <h2>
                    Commande #<?= (int) $order['id'] ?>
                </h2>

                <p>
                    Client :
                    <?= htmlspecialchars($order['prenom'] . ' ' . $order['nom']) ?>
                </p>

                <p>
                    Date :
                    <?= htmlspecialchars($order['date_commande']) ?>
                </p>

                <p>
                    Total :
                    <?= number_format((float) $order['total'], 2, ',', ' ') ?> €
                </p>

                <p>
                    Statut actuel :
                    <?= htmlspecialchars($statuts[$order['statut']] ?? $order['statut']) ?>
                </p>

                <form action="index.php?page=update_order_status" method="POST">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                    >

                    <input
                        type="hidden"
                        name="order_id"
                        value="<?= (int) $order['id'] ?>"
                    >

                    <label for="statut-<?= (int) $order['id'] ?>">
                        Modifier le statut :
                    </label>

                    <select
                        name="statut"
                        id="statut-<?= (int) $order['id'] ?>"
                        required
                    >

                        <?php foreach ($statuts as $valeur => $libelle): ?>

                            <option
                                value="<?= htmlspecialchars($valeur) ?>"
                                <?= $order['statut'] === $valeur ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($libelle) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button type="submit" class="btn">
                        Enregistrer le statut
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</section>
