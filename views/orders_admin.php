<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>📦 Gestion des commandes</h2>
</div>

<?php if (isset($_SESSION['success'])): ?>
    <p class="success"><?= $_SESSION['success'] ?></p>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!-- Filtres par statut -->
<div class="filter-form" style="text-align: center;">
    <a href="index.php?page=orders&status=all" class="btn-small">Toutes</a>
    <a href="index.php?page=orders&status=en_attente" class="btn-small" style="background: #f39c12;">⏳ En attente</a>
    <a href="index.php?page=orders&status=confirmee" class="btn-small" style="background: #3498db;">✅ Confirmées</a>
    <a href="index.php?page=orders&status=preparee" class="btn-small" style="background: #9b59b6;">📦 Préparées</a>
    <a href="index.php?page=orders&status=livree" class="btn-small" style="background: #27ae60;">🚚 Livrées</a>
    <a href="index.php?page=orders&status=annulee" class="btn-small" style="background: #e74c3c;">❌ Annulées</a>
</div>

<table>
    <thead>
        <tr>
            <th>#ID</th>
            <th>Client</th>
            <th>Téléphone</th>
            <th>Total</th>
            <th>Type</th>
            <th>Filiale</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($orders)): ?>
            <tr><td colspan="9" class="empty">Aucune commande</td></tr>
        <?php else: ?>
            <?php foreach ($orders as $o): ?>
                <tr>
                    <td>#<?= $o['id'] ?></td>
                    <td><strong><?= htmlspecialchars($o['customer_name']) ?></strong></td>
                    <td><?= htmlspecialchars($o['customer_phone']) ?></td>
                    <td><strong style="color: #e74c3c;"><?= $o['total'] ?> DH</strong></td>
                    <td><?= $o['delivery_type'] === 'retrait' ? '🏪' : '🚚' ?></td>
                    <td><?= htmlspecialchars($o['branch_name'] ?? '-') ?></td>
                    <td>
                        <?php
                        $badges = [
                            'en_attente' => ['⏳ En attente', '#f39c12'],
                            'confirmee'  => ['✅ Confirmée',  '#3498db'],
                            'preparee'   => ['📦 Préparée',  '#9b59b6'],
                            'livree'     => ['🚚 Livrée',    '#27ae60'],
                            'annulee'    => ['❌ Annulée',   '#e74c3c'],
                        ];
                        $b = $badges[$o['status']] ?? ['?', '#95a5a6'];
                        ?>
                        <span style="background: <?= $b[1] ?>; color: white; padding: 4px 10px; border-radius: 15px; font-size: 0.85rem;">
                            <?= $b[0] ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
                    <td>
                        <a href="index.php?page=order_details&id=<?= $o['id'] ?>" class="btn-small">
                            👁 Voir
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require 'views/partials/footer.php'; ?>