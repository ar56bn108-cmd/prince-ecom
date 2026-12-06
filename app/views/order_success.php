
<section class="container auth-section">

    <div class="auth-card">

        <h1>Commande confirmée !</h1>

        <p>
            Merci pour votre commande chez Prince Ecom.
        </p>

        <?php if (isset($_SESSION['last_order_id'])): ?>

            <p>
                Votre numéro de commande est :
                <strong>
                    #<?= (int) $_SESSION['last_order_id'] ?>
                </strong>
            </p>

            <?php unset($_SESSION['last_order_id']); ?>

        <?php endif; ?>

        <a href="index.php" class="btn">
            Retour à l'accueil
        </a>

    </div>

</section>
