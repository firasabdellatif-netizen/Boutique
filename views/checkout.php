<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>✅ Finaliser la commande</h2>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="checkout-container">
    
    <!-- Formulaire -->
    <div class="checkout-form">
        <form method="POST" action="index.php?page=checkout" id="checkoutForm">
            
            <h3>👤 Vos informations</h3>
            
            <label>Nom complet *</label>
            <input type="text" name="name" required placeholder="Ex: Ahmed Ali">
            
            <label>Téléphone *</label>
            <input type="tel" name="phone" required placeholder="Ex: 06XXXXXXXX">
            
            <label>Email (optionnel)</label>
            <input type="email" name="email" placeholder="votre@email.com">
            
            <h3 style="margin-top: 30px;">📦 Mode de livraison</h3>
            
            <div style="display: flex; gap: 20px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="radio" name="delivery_type" value="retrait" checked onchange="toggleDelivery()">
                    <span style="margin-left: 8px;">🏪 Retrait en magasin</span>
                </label>
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="radio" name="delivery_type" value="livraison" onchange="toggleDelivery()">
                    <span style="margin-left: 8px;">🚚 Livraison à domicile</span>
                </label>
            </div>
            
            <div id="retraitFields">
                <label style="margin-top: 15px;">Choisir la filiale *</label>
                <select name="branch_id" id="branchSelect">
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?> - <?= htmlspecialchars($b['address']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div id="livraisonFields" style="display: none;">
                <label style="margin-top: 15px;">Adresse de livraison *</label>
                <textarea name="address" rows="3" placeholder="Adresse complète..."></textarea>
            </div>
            
            <label style="margin-top: 15px;">Notes (optionnel)</label>
            <textarea name="notes" rows="2" placeholder="Remarques particulières..."></textarea>
            
            <input type="hidden" name="items" id="itemsInput">
            
            <button type="submit" class="btn-primary" style="margin-top: 20px;">
                🎉 Confirmer la commande
            </button>
        </form>
    </div>
    
    <!-- Récapitulatif -->
    <div class="checkout-summary">
        <h3>📋 Récapitulatif</h3>
        <div id="orderItems"></div>
        <hr>
        <p class="total">Total : <span id="orderTotal">0</span> DH</p>
    </div>
</div>

<script>
function toggleDelivery() {
    const type = document.querySelector('input[name="delivery_type"]:checked').value;
    document.getElementById('retraitFields').style.display = type === 'retrait' ? 'block' : 'none';
    document.getElementById('livraisonFields').style.display = type === 'livraison' ? 'block' : 'none';
    document.getElementById('branchSelect').required = (type === 'retrait');
}

function displayOrder() {
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    if (cart.length === 0) {
        window.location.href = 'index.php?page=cart';
        return;
    }
    
    let total = 0;
    let html = '';
    let items = [];
    
    cart.forEach(item => {
        const subtotal = item.price * item.quantity;
        total += subtotal;
        html += `
            <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee;">
                <div>
                    <strong>${item.name}</strong><br>
                    <small>${item.size} / ${item.color}</small><br>
                    <small>${item.quantity} × ${item.price} DH</small>
                </div>
                <strong>${subtotal} DH</strong>
            </div>
        `;
        // Utiliser variant_id (vrai)
        items.push({
            variant_id: item.variant_id,
            quantity: item.quantity,
            unit_price: item.price
        });
    });
    
    document.getElementById('orderItems').innerHTML = html;
    document.getElementById('orderTotal').textContent = total;
    document.getElementById('itemsInput').value = JSON.stringify(items);
}

// Vider le panier après commande
document.getElementById('checkoutForm').addEventListener('submit', function() {
    setTimeout(() => localStorage.removeItem('cart'), 500);
});

displayOrder();
</script>

<?php require 'views/partials/footer.php'; ?>