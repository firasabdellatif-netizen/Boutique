<?php require 'views/partials/header.php'; ?>

<section class="hero">
    <h2>Bienvenue dans notre boutique</h2>
    <p>Découvrez nos collections de vêtements</p>
    <a href="index.php?page=catalogue" class="btn">Voir le catalogue</a>
</section>

<section class="featured">
    <h2>Nos produits phares</h2>
    <div class="product-grid">
        <?php foreach (array_slice($products, 0, 6) as $product): ?>
            <div class="product-card">
                <?php if (!empty($product['image'])): ?>
                 <img src="assets/uploads/products/<?= $product['image'] ?>" 
     alt="<?= htmlspecialchars($product['name']) ?>"
     class="product-image"
     style="width: 100%; height: 220px; object-fit: cover; display: block; border-radius: 8px; margin-bottom: 10px;">
                <?php else: ?>
                    <div class="no-image">📷 Pas d'image</div>
                <?php endif; ?>
                
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <p class="price"><?= $product['price'] ?> DH</p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require 'views/partials/footer.php'; ?>