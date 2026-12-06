
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'Prince-Ecom', ENT_QUOTES, 'UTF-8') ?></title>

    <link rel="stylesheet"
      href="/prince-ecom/public/assets/css/style.css?v=11">
</head>

<body>

<header class="header">

    <div class="container">

        <a href="index.php" class="logo">
            Prince-Ecom
        </a>

        <button
            class="burger-menu"
            id="burger-menu"
            aria-label="Ouvrir le menu"
            aria-expanded="false"
            aria-controls="main-nav"
            type="button"
        >

            <span></span>
            <span></span>
            <span></span>

        </button>

        <nav id="main-nav">

            <a href="index.php">Accueil</a>

            <a href="index.php#produits">Produits</a>

            <a href="index.php?page=cart">
                Panier (<?= array_sum($_SESSION['cart'] ?? []) ?>)
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>

                <a href="index.php?page=orders">
                    Mes commandes
                </a>

            <?php endif; ?>

            <?php if (($_SESSION['user_role'] ?? '') === 'admin'): ?>

                <a href="index.php?page=admin_orders">
                    Administration
                </a>

            <?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>

                <span>
                    Bonjour
                    <?= htmlspecialchars(
                        $_SESSION['user_nom'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </span>

                <form
                    action="index.php?page=logout"
                    method="POST"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(
                            $_SESSION['csrf_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <button
                        type="submit"
                        class="logout-button"
                    >
                        Déconnexion
                    </button>

                </form>

            <?php else: ?>

                <a href="index.php?page=register">
                    Inscription
                </a>

                <a href="index.php?page=login">
                    Connexion
                </a>

            <?php endif; ?>

        </nav>

    </div>

</header>

<main>
