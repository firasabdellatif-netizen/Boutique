<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>🎉 Commande confirmée !</h2>
</div>

<div class="success-container">
    <div style="text-align: center; padding: 40px;">
        <div style="font-size: 5rem; margin-bottom: 20px;">✅</div>
        
        <h2 style="color: #27ae60;">Merci pour votre commande !</h2>
        <p style="font-size: 1.2rem; margin: 20px 0;">
            Votre commande <strong>#<?= $order['id'] ?? '?' ?></strong> a bien été enregistrée.
        </p>
        
        <?php if (isset($order) && $order): ?>
            <div class="order-recap">
                <h3>📋 Récapitulatif</h3>
                <p><strong>Nom :</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                <p><strong>Total :</strong> <span style="color: #e74c3c; font-weight: bold;"><?= $order['total'] ?> DH</span></p>
                <p><strong>Type :</strong> <?= $order['delivery_type'] === 'retrait' ? '🏪 Retrait en magasin' : '🚚 Livraison' ?></p>
                
                <?php if ($order['delivery_type'] === 'retrait'): ?>
                    <p><strong>Filiale :</strong> <?= htmlspecialchars($order['branch_name']) ?></p>
                <?php endif; ?>
            </div>
            
            <div style="margin: 30px 0; padding: 20px; background: #fff3cd; border-radius: 8px; color: #856404;">
                📞 Nous vous contacterons rapidement au <?= htmlspecialchars($order['customer_phone']) ?> pour confirmer votre commande.
            </div>
        <?php endif; ?>
        
        <a href="index.php?page=catalogue" class="btn-primary" style="display: inline-block; text-decoration: none; width: auto; padding: 12px 30px; margin-top: 20px;">
            🛍️ Continuer mes achats
        </a>
    </div>
</div>

<?php require 'views/partials/footer.php'; ?>