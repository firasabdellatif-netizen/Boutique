<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>📋 Commande #<?= $order['id'] ?></h2>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div style="padding: 20px;">
    <a href="index.php?page=orders" class="btn-small">← Retour</a>
</div>

<div class="order-details-grid">
    
    <!-- Infos client -->
    <div class="branch-section">
        <h3>👤 Client</h3>
        <p><strong>Nom :</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
        <p><strong>Téléphone :</strong> 
            <a href="tel:<?= $order['customer_phone'] ?>"><?= htmlspecialchars($order['customer_phone']) ?></a>
        </p>
        <?php if (!empty($order['customer_email'])): ?>
            <p><strong>Email :</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
        <?php endif; ?>
        
        <h3 style="margin-top: 20px;">📦 Livraison</h3>
        <p><strong>Type :</strong> 
            <?= $order['delivery_type'] === 'retrait' ? '🏪 Retrait en magasin' : '🚚 Livraison à domicile' ?>
        </p>
        <?php if ($order['delivery_type'] === 'retrait'): ?>
            <p><strong>Filiale :</strong> <?= htmlspecialchars($order['branch_name']) ?></p>
        <?php else: ?>
            <p><strong>Adresse :</strong> <?= nl2br(htmlspecialchars($order['customer_address'])) ?></p>
        <?php endif; ?>
        
        <?php if (!empty($order['notes'])): ?>
            <p><strong>Notes :</strong> <?= nl2br(htmlspecialchars($order['notes'])) ?></p>
        <?php endif; ?>
    </div>
    
    <!-- Actions -->
    <div class="branch-section">
        <h3>⚙️ Actions</h3>
        
        <p><strong>Statut actuel :</strong>
            <?php
            $badges = [
                'en_attente' => ['⏳ En attente', '#f39c12'],
                'confirmee'  => ['✅ Confirmée',  '#3498db'],
                'preparee'   => ['📦 Préparée',  '#9b59b6'],
                'livree'     => ['🚚 Livrée',    '#27ae60'],
                'annulee'    => ['❌ Annulée',   '#e74c3c'],
            ];
            $b = $badges[$order['status']] ?? ['?', '#95a5a6'];
            ?>
            <span style="background: <?= $b[1] ?>; color: white; padding: 5px 12px; border-radius: 15px;">
                <?= $b[0] ?>
            </span>
        </p>
        
        <?php if ($order['status'] === 'en_attente'): ?>
            <a href="index.php?page=order_confirm&id=<?= $order['id'] ?>" 
               class="btn-primary" 
               style="display: block; text-decoration: none; text-align: center; margin: 10px 0;"
               onclick="return confirm('Confirmer cette commande ? Le stock sera décrémenté.')">
                ✅ Confirmer la commande
            </a>
        <?php endif; ?>
        
        <form method="POST" action="index.php?page=order_update_status">
            <input type="hidden" name="id" value="<?= $order['id'] ?>">
            <label>Changer le statut :</label>
            <select name="status" style="width: 100%; padding: 10px; margin: 10px 0;">
                <option value="en_attente" <?= $order['status'] === 'en_attente' ? 'selected' : '' ?>>⏳ En attente</option>
                <option value="confirmee"  <?= $order['status'] === 'confirmee'  ? 'selected' : '' ?>>✅ Confirmée</option>
                <option value="preparee"   <?= $order['status'] === 'preparee'   ? 'selected' : '' ?>>📦 Préparée</option>
                <option value="livree"     <?= $order['status'] === 'livree'     ? 'selected' : '' ?>>🚚 Livrée</option>
                <option value="annulee"    <?= $order['status'] === 'annulee'    ? 'selected' : '' ?>>❌ Annulée</option>
            </select>
            <button type="submit" class="btn-small">💾 Enregistrer</button>
        </form>
    </div>
</div>

<!-- Articles commandés -->
<div class="branch-section">
    <h3>🛍️ Articles commandés</h3>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Produit</th>
                <th>Taille</th>
                <th>Couleur</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>
                        <?php if (!empty($item['image'])): ?>
                            <img src="assets/uploads/products/<?= $item['image'] ?>" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #ecf0f1; display: flex; align-items: center; justify-content: center; border-radius: 5px;">📷</div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                    <td><?= $item['size'] ?></td>
                    <td><?= $item['color'] ?></td>
                    <td><?= $item['unit_price'] ?> DH</td>
                    <td><?= $item['quantity'] ?></td>
                    <td><strong><?= $item['unit_price'] * $item['quantity'] ?> DH</strong></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6"><strong>TOTAL</strong></td>
                <td><strong style="color: #e74c3c; font-size: 1.2rem;"><?= $order['total'] ?> DH</strong></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php require 'views/partials/footer.php'; ?>