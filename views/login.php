<?php require 'views/partials/header.php'; ?>

<div class="login-container">
    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?page=login">
        <label>Email</label>
        <input type="email" name="email" placeholder="admin@boutique.com" required>

        <label>Mot de passe</label>
        <input type="password" name="password" placeholder="••••••••" required>

        <button type="submit">Se connecter</button>
    </form>

    <div class="login-info">
        <p><strong>Compte de test :</strong></p>
        <p>Email : admin@boutique.com</p>
        <p>Mot de passe : admin123</p>
    </div>
</div>

<?php require 'views/partials/footer.php'; ?>