<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <h1>👗 Ma Boutique</h1>
       <ul>
    <li><a href="index.php?page=home">Accueil</a></li>
    <li><a href="index.php?page=catalogue">🛍️ Catalogue</a></li>
    <li><a href="index.php?page=cart">🛒 Panier</a></li>

    <?php if (isset($_SESSION['user'])): ?>
        <li><a href="index.php?page=dashboard">Dashboard</a></li>
        <li><a href="index.php?page=stock">Stock</a></li>
        <li><a href="index.php?page=vente">Vente</a></li>
        <li><a href="index.php?page=orders">📦 Commandes</a></li>
        <li><a href="index.php?page=transfert">🔄 Transferts</a></li>
        
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <li><a href="index.php?page=produits">📦 Produits</a></li>
        <?php endif; ?>
        
        <li>
            <a href="index.php?page=logout">
                Déconnexion (<?= $_SESSION['user']['name'] ?>)
            </a>
        </li>
    <?php else: ?>
        <li><a href="index.php?page=login">Connexion</a></li>
    <?php endif; ?>
</ul>
    </nav>
</header>

<main>