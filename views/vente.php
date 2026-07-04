<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>🛒 Nouvelle vente</h2>
    <p>Filiale actuelle : <strong><?= $currentBranch['name'] ?></strong></p>
</div>

<?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <form method="GET" class="filter-form">
        <input type="hidden" name="page" value="vente">
        <label>👨‍💼 Admin - Choisir la filiale :</label>
        <select name="branch_id" onchange="this.form.submit()">
            <?php foreach ($branches as $b): ?>
                <option value="<?= $b['id'] ?>" <?= $b['id'] == $currentBranch['id'] ? 'selected' : '' ?>>
                    <?= $b['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Ajouter branch_id caché dans le formulaire de vente -->
<div class="vente-container">

    <div class="produits-dispo">
        <h3>Produits disponibles</h3>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stock as $s): ?>
                    <?php if ($s['quantity'] > 0): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($s['product_name']) ?><br>
                                <small><?= $s['size'] ?> / <?= $s['color'] ?></small>
                            </td>
                            <td><?= $s['price'] ?> DH</td>
                            <td><?= $s['quantity'] ?></td>
                            <td>
                                <button 
                                    class="btn-small" 
                                    onclick="addToCart(<?= $s['variant_id'] ?>, '<?= htmlspecialchars($s['product_name']) ?> - <?= $s['size'] ?>/<?= $s['color'] ?>', <?= $s['price'] ?>)">
                                    ➕ Ajouter
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panier">
        <h3>🛍️ Panier</h3>
        <div id="cart">
            <p class="empty">Panier vide</p>
        </div>
        <hr>
        <p class="total">Total : <span id="total">0</span> DH</p>

        <form method="POST" id="saleForm">
            <input type="hidden" name="items" id="itemsInput">
            <input type="hidden" name="branch_id" value="<?= $currentBranch['id'] ?>">
            <button type="submit" class="btn-primary">💰 Valider la vente</button>
        </form>
    </div>
</div>

<script>
let cart = [];

function addToCart(variantId, name, price) {
    const existing = cart.find(i => i.variant_id === variantId);
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ variant_id: variantId, name: name, unit_price: price, quantity: 1 });
    }
    renderCart();
}

function removeFromCart(variantId) {
    cart = cart.filter(i => i.variant_id !== variantId);
    renderCart();
}

function renderCart() {
    const div = document.getElementById('cart');
    let total = 0;
    
    if (cart.length === 0) {
        div.innerHTML = '<p class="empty">Panier vide</p>';
        document.getElementById('total').textContent = 0;
        return;
    }

    div.innerHTML = cart.map(item => {
        total += item.unit_price * item.quantity;
        return `
            <div class="cart-item">
                <div>
                    <strong>${item.name}</strong><br>
                    <small>${item.quantity} x ${item.unit_price} DH</small>
                </div>
                <div>
                    <strong>${item.unit_price * item.quantity} DH</strong>
                    <button onclick="removeFromCart(${item.variant_id})" class="btn-remove">✖</button>
                </div>
            </div>
        `;
    }).join('');
    
    document.getElementById('total').textContent = total;
    document.getElementById('itemsInput').value = JSON.stringify(cart);
}

document.getElementById('saleForm').addEventListener('submit', function(e) {
    if (cart.length === 0) {
        e.preventDefault();
        alert('Le panier est vide !');
    }
});
</script>

<?php require 'views/partials/footer.php'; ?>