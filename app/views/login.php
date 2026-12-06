<section class="auth-section">

    <div class="auth-card">

        <h1>Connexion</h1>

        <?php if (!empty($error)): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label for="email">Adresse e-mail</label>

            <input
                type="email"
                id="email"
                name="email"
                required
            >

            <label for="mot_de_passe">Mot de passe</label>

            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                required
            >

            <button type="submit" class="btn">
                Se connecter
            </button>

        </form>

        <p>
            Pas encore de compte ?
            <a href="index.php?page=register">Créer un compte</a>
        </p>

    </div>

</section>