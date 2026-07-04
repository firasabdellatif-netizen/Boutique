<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>🛍️ Notre Catalogue</h2>
    <p>Cliquez sur un produit pour voir les détails</p>
</div>

<!-- Bouton panier flottant -->
<div class="floating-cart">
    <a href="index.php?page=cart" class="cart-btn">
        🛒 Panier (<span id="cartCount">0</span>)
    </a>
</div>

<div class="product-grid">
    <?php foreach ($products as $product): ?>
        <a href="index.php?page=product&id=<?= $product['id'] ?>" 
           style="text-decoration: none; color: inherit;">
            <div class="product-card">
                <?php if (!empty($product['image'])): ?>
                    <img src="assets/uploads/products/<?= $product['image'] ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>"
                         style="width: 100%; height: 220px; object-fit: cover; display: block; border-radius: 8px; margin-bottom: 10px;">
                <?php else: ?>
                    <div style="width: 100%; height: 220px; background: #ecf0f1; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 10px;">📷 Pas d'image</div>
                <?php endif; ?>
                
                <h3><?= htmlspecialchars($product['name']) ?></h3>
                <p class="category"><?= htmlspecialchars($product['category_name'] ?? 'Non classé') ?></p>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <p class="price"><?= $product['price'] ?> DH</p>
                
                <div class="btn-primary" style="margin-top: 10px; text-align: center;">
                    👁 Voir le produit
                </div>
            </div>
        </a>
    <?php endforeach; ?>
</div>

<script>
function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById('cartCount').textContent = count;
}
updateCartCount();
</script>

<?php require 'views/partials/footer.php'; ?>