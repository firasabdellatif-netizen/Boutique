<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>🔄 Transferts entre filiales</h2>
    <p>Déplacer du stock d'une filiale vers une autre</p>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <p class="error"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Sélection filiale source -->
<form method="GET" class="filter-form">
    <input type="hidden" name="page" value="transfert">
    <label>📍 Filiale source :</label>
    <select name="from_branch_id" onchange="this.form.submit()">
        <?php foreach ($branches as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $b['id'] == $currentBranch['id'] ? 'selected' : '' ?>>
                <?= $b['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<div class="transfer-container">

    <!-- Stock disponible dans la filiale source -->
    <div class="produits-dispo">
        <h3>📦 Stock disponible - <?= $currentBranch['name'] ?></h3>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Taille/Couleur</th>
                    <th>Stock</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stock as $s): ?>
                    <?php if ($s['quantity'] > 0): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['product_name']) ?></td>
                            <td><?= $s['size'] ?> / <?= $s['color'] ?></td>
                            <td><?= $s['quantity'] ?></td>
                            <td>
                                <button 
                                    class="btn-small" 
                                    onclick="addToTransfer(<?= $s['variant_id'] ?>, '<?= htmlspecialchars($s['product_name']) ?> - <?= $s['size'] ?>/<?= $s['color'] ?>', <?= $s['quantity'] ?>)">
                                    ➕ Ajouter
                                </button>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Panier de transfert -->
    <div class="panier">
        <h3>📋 Articles à transférer</h3>
        <div id="transferCart">
            <p class="empty">Aucun article sélectionné</p>
        </div>
        <hr>
        
        <form method="POST" id="transferForm">
            <input type="hidden" name="from_branch_id" value="<?= $currentBranch['id'] ?>">
            <input type="hidden" name="items" id="itemsInput">
            
            <label><strong>🎯 Filiale destination :</strong></label>
            <select name="to_branch_id" required style="width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 2px solid #e0e0e0;">
                <option value="">-- Choisir --</option>
                <?php foreach ($branches as $b): ?>
                    <?php if ($b['id'] != $currentBranch['id']): ?>
                        <option value="<?= $b['id'] ?>"><?= $b['name'] ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn-primary">🚚 Valider le transfert</button>
        </form>
    </div>
</div>

<!-- Historique des transferts -->
<div class="branch-section">
    <h3>📜 Historique des transferts</h3>
    <?php if (empty($transfers)): ?>
        <p class="empty">Aucun transfert enregistré</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>De</th>
                    <th>Vers</th>
                    <th>Utilisateur</th>
                    <th>Date</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transfers as $t): ?>
                    <tr>
                        <td>#<?= $t['id'] ?></td>
                        <td>📤 <?= htmlspecialchars($t['from_branch_name']) ?></td>
                        <td>📥 <?= htmlspecialchars($t['to_branch_name']) ?></td>
                        <td><?= htmlspecialchars($t['user_name']) ?></td>
                        <td><?= $t['created_at'] ?></td>
                        <td>
                            <a href="index.php?page=transfert_details&id=<?= $t['id'] ?>" class="btn-small">👁 Voir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
let transferItems = [];

function addToTransfer(variantId, name, maxStock) {
    const existing = transferItems.find(i => i.variant_id === variantId);
    
    if (existing) {
        if (existing.quantity >= maxStock) {
            alert('Stock maximum atteint !');
            return;
        }
        existing.quantity++;
    } else {
        transferItems.push({ 
            variant_id: variantId, 
            name: name, 
            quantity: 1, 
            max: maxStock 
        });
    }
    renderTransferCart();
}

function updateQuantity(variantId, newQty) {
    const item = transferItems.find(i => i.variant_id === variantId);
    if (item) {
        if (newQty > item.max) {
            alert('Stock disponible : ' + item.max);
            return;
        }
        if (newQty < 1) {
            removeFromTransfer(variantId);
            return;
        }
        item.quantity = parseInt(newQty);
        renderTransferCart();
    }
}

function removeFromTransfer(variantId) {
    transferItems = transferItems.filter(i => i.variant_id !== variantId);
    renderTransferCart();
}

function renderTransferCart() {
    const div = document.getElementById('transferCart');
    
    if (transferItems.length === 0) {
        div.innerHTML = '<p class="empty">Aucun article sélectionné</p>';
        document.getElementById('itemsInput').value = '';
        return;
    }

    div.innerHTML = transferItems.map(item => `
        <div class="cart-item">
            <div>
                <strong>${item.name}</strong><br>
                <small>Stock disponible : ${item.max}</small>
            </div>
            <div>
                <input type="number" 
                       value="${item.quantity}" 
                       min="1" 
                       max="${item.max}"
                       onchange="updateQuantity(${item.variant_id}, this.value)"
                       style="width: 60px; padding: 5px;">
                <button onclick="removeFromTransfer(${item.variant_id})" class="btn-remove">✖</button>
            </div>
        </div>
    `).join('');
    
    document.getElementById('itemsInput').value = JSON.stringify(
        transferItems.map(i => ({ variant_id: i.variant_id, quantity: i.quantity }))
    );
}

document.getElementById('transferForm').addEventListener('submit', function(e) {
    if (transferItems.length === 0) {
        e.preventDefault();
        alert('Ajoutez au moins un article !');
        return;
    }
    
    const toBranch = document.querySelector('select[name="to_branch_id"]').value;
    if (!toBranch) {
        e.preventDefault();
        alert('Choisissez une filiale destination !');
        return;
    }
});
</script>

<?php require 'views/partials/footer.php'; ?>