
<?php

$cart = $_SESSION['cart'] ?? [];

$total = 0;
$cartProducts = [];

foreach ($cart as $productId => $quantity) {

    $product = $productModel->getById((int) $productId);

    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        continue;
    }

    $quantity = (int) $quantity;

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
        continue;
    }

    $subtotal = (float) $product['prix'] * $quantity;

    $total += $subtotal;

    $cartProducts[] = [
        'product' => $product,
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}

?>

<section class="cart-section">

    <div class="container">

        <h1>Mon panier</h1>

        <?php if (!empty($_SESSION['checkout_error'])): ?>

            <div class="alert alert-error">
                <?= htmlspecialchars($_SESSION['checkout_error'], ENT_QUOTES, 'UTF-8') ?>
            </div>

            <?php unset($_SESSION['checkout_error']); ?>

        <?php endif; ?>

        <?php if (empty($cartProducts)): ?>

            <div class="cart-empty">

                <h2>Votre panier est vide</h2>

                <p>Vous n'avez pas encore ajouté de produit.</p>

                <a href="index.php" class="btn">
                    Découvrir les produits
                </a>

            </div>

        <?php else: ?>

            <div class="cart-products">

                <?php foreach ($cartProducts as $item): ?>

                    <?php
                    $product = $item['product'];
                    $quantity = $item['quantity'];
                    $subtotal = $item['subtotal'];
                    ?>

                    <article class="cart-item">

                        <div class="cart-item-info">

                            <h2>
                                <?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </h2>

                            <p>
                                Prix unitaire :
                                <?= number_format((float) $product['prix'], 2, ',', ' ') ?>
                                €
                            </p>

                            <p>
                                Sous-total :
                                <strong>
                                    <?= number_format($subtotal, 2, ',', ' ') ?> €
                                </strong>
                            </p>

                        </div>

                        <div class="cart-item-actions">

                            <div class="cart-quantity">

                                <form
                                    action="index.php?page=update_cart"
                                    method="POST"
                                >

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

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="decrease"
                                    >

                                    <button type="submit">-</button>

                                </form>

                                <span><?= $quantity ?></span>

                                <form
                                    action="index.php?page=update_cart"
                                    method="POST"
                                >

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

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="increase"
                                    >

                                    <button type="submit">+</button>

                                </form>

                            </div>

                            <form
                                action="index.php?page=update_cart"
                                method="POST"
                            >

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

                                <input
                                    type="hidden"
                                    name="action"
                                    value="remove"
                                >

                                <button
                                    type="submit"
                                    class="cart-remove-button"
                                >
                                    Supprimer
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <div class="cart-summary">

                <h2>
                    Total :
                    <?= number_format($total, 2, ',', ' ') ?> €
                </h2>

                <?php if (isset($_SESSION['user_id'])): ?>

                    <form
                        action="index.php?page=checkout"
                        method="POST"
                    >

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <input
                            type="hidden"
                            name="checkout_token"
                            value="<?= htmlspecialchars($_SESSION['checkout_token'], ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button
                            type="submit"
                            class="btn checkout-button"
                        >
                            Valider ma commande
                        </button>

                    </form>

                <?php else: ?>

                    <p>
                        Vous devez être connecté pour commander.
                    </p>

                    <a
                        href="index.php?page=login"
                        class="btn"
                    >
                        Se connecter
                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </div>

</section>
