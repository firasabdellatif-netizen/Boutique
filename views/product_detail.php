<?php require 'views/partials/header.php'; ?>

<!-- Bouton panier flottant -->
<div class="floating-cart">
    <a href="index.php?page=cart" class="cart-btn">
        🛒 Panier (<span id="cartCount">0</span>)
    </a>
</div>

<div style="padding: 20px;">
    <a href="index.php?page=catalogue" class="btn-small">← Retour au catalogue</a>
</div>

<div class="product-detail-container">
    
    <!-- Image -->
    <div class="product-detail-image">
        <?php if (!empty($product['image'])): ?>
            <img src="assets/uploads/products/<?= $product['image'] ?>" 
                 alt="<?= htmlspecialchars($product['name']) ?>">
        <?php else: ?>
            <div class="no-detail-image">📷 Pas d'image</div>
        <?php endif; ?>
    </div>
    
    <!-- Infos -->
    <div class="product-detail-info">
        <p class="category"><?= htmlspecialchars($product['category_name']) ?></p>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <p class="price-large"><?= $product['price'] ?> DH</p>
        <p class="description"><?= htmlspecialchars($product['description']) ?></p>
        
        <hr>
        
        <!-- Sélecteur de TAILLE -->
        <div class="selector-group">
            <label>📏 Taille :</label>
            <div class="size-selector">
                <?php foreach ($sizes as $size): ?>
                    <button class="size-btn" 
                            data-size="<?= htmlspecialchars($size) ?>"
                            onclick="selectSize(this, '<?= htmlspecialchars($size) ?>')">
                        <?= htmlspecialchars($size) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Sélecteur de COULEUR -->
        <div class="selector-group">
            <label>🎨 Couleur :</label>
            <div class="color-selector">
                <?php foreach ($colors as $color): ?>
                    <button class="color-btn" 
                            data-color="<?= htmlspecialchars($color) ?>"
                            onclick="selectColor(this, '<?= htmlspecialchars($color) ?>')">
                        <?= htmlspecialchars($color) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Disponibilité -->
        <div id="availability" class="availability" style="display: none;">
            <h4>📍 Disponibilité :</h4>
            <div id="availabilityContent"></div>
        </div>
        
        <!-- Quantité + Ajouter -->
        <div id="addToCartSection" style="display: none;">
            <div class="quantity-selector">
                <label>Quantité :</label>
                <div class="qty-controls">
                    <button onclick="changeQty(-1)">-</button>
                    <span id="qtyValue">1</span>
                    <button onclick="changeQty(1)">+</button>
                </div>
            </div>
            
            <button onclick="addToCart()" class="btn-primary" style="margin-top: 20px; font-size: 1.1rem;">
                🛒 Ajouter au panier
            </button>
        </div>
        
        <p id="selectPrompt" style="color: #e74c3c; margin-top: 20px;">
            ⚠️ Veuillez sélectionner une taille et une couleur
        </p>
    </div>
</div>

<script>
// Variables globales
const product = <?= json_encode([
    'id'    => $product['id'],
    'name'  => $product['name'],
    'price' => (float)$product['price'],
    'image' => $product['image'] ?? ''
]) ?>;

const variants = <?= json_encode($variants) ?>;

let selectedSize = null;
let selectedColor = null;
let selectedVariant = null;
let quantity = 1;

// Sélection taille
function selectSize(btn, size) {
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedSize = size;
    checkVariant();
}

// Sélection couleur
function selectColor(btn, color) {
    document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedColor = color;
    checkVariant();
}

// Chercher la variante qui correspond
function checkVariant() {
    if (!selectedSize || !selectedColor) {
        return;
    }
    
    // Trouver la variante correspondante
    selectedVariant = variants.find(v => 
        v.size === selectedSize && v.color === selectedColor
    );
    
    if (!selectedVariant) {
        showAvailability(`
            <p style="color: #e74c3c; font-weight: bold;">
                ❌ Cette combinaison n'existe pas
            </p>
        `);
        document.getElementById('addToCartSection').style.display = 'none';
        document.getElementById('selectPrompt').style.display = 'none';
        return;
    }
    
    // Afficher la disponibilité par filiale
    let html = '<table class="stock-table">';
    let hasStock = false;
    
    selectedVariant.stocks.forEach(stock => {
        const badge = stock.quantity > 5 ? 
            '<span class="badge badge-success">✅ Disponible</span>' :
            stock.quantity > 0 ? 
                '<span class="badge badge-warning">⚠️ Stock limité</span>' :
                '<span class="badge badge-danger">❌ Rupture</span>';
        
        if (stock.quantity > 0) hasStock = true;
        
        html += `
            <tr>
                <td>📍 ${stock.branch_name}</td>
                <td><strong>${stock.quantity}</strong> unités</td>
                <td>${badge}</td>
            </tr>
        `;
    });
    html += '</table>';
    
    if (!hasStock) {
        html += '<p style="color: #e74c3c; margin-top: 10px;">😔 Cet article est actuellement en rupture de stock partout.</p>';
    }
    
    showAvailability(html);
    
    // Afficher le bouton d'ajout si stock disponible
    if (hasStock) {
        document.getElementById('addToCartSection').style.display = 'block';
        document.getElementById('selectPrompt').style.display = 'none';
    } else {
        document.getElementById('addToCartSection').style.display = 'none';
    }
}

function showAvailability(html) {
    document.getElementById('availability').style.display = 'block';
    document.getElementById('availabilityContent').innerHTML = html;
}

// Changer quantité
function changeQty(delta) {
    quantity = Math.max(1, quantity + delta);
    document.getElementById('qtyValue').textContent = quantity;
}

// Ajouter au panier
function addToCart() {
    if (!selectedVariant) {
        alert('Veuillez sélectionner une taille et une couleur');
        return;
    }
    
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    // Chercher si cette variante existe déjà dans le panier
    const existing = cart.find(i => i.variant_id === selectedVariant.variant_id);
    
    if (existing) {
        existing.quantity += quantity;
    } else {
        cart.push({
            product_id: product.id,
            variant_id: selectedVariant.variant_id,
            name: product.name,
            size: selectedVariant.size,
            color: selectedVariant.color,
            price: product.price,
            image: product.image,
            quantity: quantity
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    
    showNotification(`✅ ${product.name} (${selectedVariant.size}/${selectedVariant.color}) x${quantity} ajouté !`);
    
    // Reset quantité
    quantity = 1;
    document.getElementById('qtyValue').textContent = 1;
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    const count = cart.reduce((sum, item) => sum + item.quantity, 0);
    document.getElementById('cartCount').textContent = count;
}

function showNotification(message) {
    const notif = document.createElement('div');
    notif.className = 'notification';
    notif.textContent = message;
    document.body.appendChild(notif);
    
    setTimeout(() => notif.classList.add('show'), 10);
    setTimeout(() => {
        notif.classList.remove('show');
        setTimeout(() => notif.remove(), 300);
    }, 3000);
}

updateCartCount();
</script>

<?php require 'views/partials/footer.php'; ?>