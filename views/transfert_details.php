<?php require 'views/partials/header.php'; ?>

<div class="page-title">
    <h2>📋 Détails du transfert</h2>
</div>

<div class="branch-section">
    <a href="index.php?page=transfert" class="btn-small">← Retour</a>
    
    <h3>Articles transférés</h3>
    
    <?php if (empty($items)): ?>
        <p class="empty">Aucun article dans ce transfert</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Taille</th>
                    <th>Couleur</th>
                    <th>Quantité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                        <td><?= $item['size'] ?></td>
                        <td><?= $item['color'] ?></td>
                        <td><strong><?= $item['quantity'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php require 'views/partials/footer.php'; ?>